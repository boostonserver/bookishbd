<?php

declare(strict_types=1);

namespace App\Services\Orders;

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Models\Admin;
use App\Models\Order;
use App\Models\OrderPayment;
use App\Models\OrderStatusHistory;
use App\Support\Money;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

final class OrderPaymentService
{
    /**
     * Verify a pending payment that was created by checkout.
     *
     * This deliberately does not pretend to call a payment gateway. The admin
     * confirms a provider transaction/reference after checking the provider.
     */
    public function verify(
        Order $order,
        OrderPayment $payment,
        Admin $admin,
        ?string $transactionId,
        ?string $reference,
        bool $autoConfirmOrder = false,
    ): Order {
        return DB::transaction(function () use ($order, $payment, $admin, $transactionId, $reference, $autoConfirmOrder): Order {
            /** @var Order $lockedOrder */
            $lockedOrder = Order::query()->lockForUpdate()->findOrFail($order->getKey());
            /** @var OrderPayment $lockedPayment */
            $lockedPayment = OrderPayment::query()->lockForUpdate()->findOrFail($payment->getKey());

            $this->assertPaymentBelongsToOrder($lockedOrder, $lockedPayment);
            $this->assertOrderAcceptsPayment($lockedOrder);

            if ($lockedPayment->status === PaymentStatus::Paid) {
                return $this->refreshPaymentState($lockedOrder);
            }

            if (in_array($lockedPayment->status, [
                PaymentStatus::Cancelled,
                PaymentStatus::RefundPending,
                PaymentStatus::PartiallyRefunded,
                PaymentStatus::Refunded,
            ], true)) {
                throw ValidationException::withMessages([
                    'payment' => 'This payment can no longer be verified as paid.',
                ]);
            }

            $transactionId = $this->normalizeNullable($transactionId)
                ?? $this->normalizeNullable($lockedPayment->provider_transaction_id);
            $reference = $this->normalizeNullable($reference)
                ?? $this->normalizeNullable($lockedPayment->provider_reference);

            $payload = (array) $lockedPayment->provider_payload;
            $hasUploadedProof = ! empty($payload['proof']['path']);

            if (
                $lockedPayment->method !== PaymentMethod::CashOnDelivery->value
                && $transactionId === null
                && $reference === null
                && ! $hasUploadedProof
            ) {
                throw ValidationException::withMessages([
                    'provider_transaction_id' => 'Provide a provider transaction ID or reference before verifying a non-COD payment.',
                ]);
            }

            $this->assertTransactionIdAvailable($lockedPayment->provider, $transactionId, (int) $lockedPayment->getKey());

            $lockedPayment->forceFill([
                'status' => PaymentStatus::Paid,
                'provider_transaction_id' => $transactionId,
                'provider_reference' => $reference,
                'paid_at' => now(),
                'failed_at' => null,
                'provider_payload' => array_merge($payload, [
                    'verified_manually' => true,
                    'verified_by_admin_id' => (int) $admin->getKey(),
                    'verified_at' => now()->toIso8601String(),
                ]),
            ])->save();

            $this->paymentHistory(
                $lockedOrder,
                $admin,
                'পেমেন্ট অ্যাডমিন দ্বারা যাচাই ও অনুমোদিত হয়েছে।',
                $lockedPayment,
            );

            $refreshed = $this->refreshPaymentState($lockedOrder);

            if ($autoConfirmOrder && $refreshed->status === OrderStatus::Pending) {
                $refreshed = app(OrderStatusService::class)->change(
                    $refreshed,
                    OrderStatus::Confirmed,
                    $admin,
                    'পেমেন্ট যাচাই সফল হওয়ায় অর্ডারটি কনফার্ম করা হয়েছে।',
                );
            }

            return $refreshed;
        }, attempts: 3);
    }

    /**
     * Reject a submitted manual or pending payment and explain why.
     */
    public function reject(
        Order $order,
        OrderPayment $payment,
        Admin $admin,
        string $reason,
    ): Order {
        return DB::transaction(function () use ($order, $payment, $admin, $reason): Order {
            /** @var Order $lockedOrder */
            $lockedOrder = Order::query()->lockForUpdate()->findOrFail($order->getKey());
            /** @var OrderPayment $lockedPayment */
            $lockedPayment = OrderPayment::query()->lockForUpdate()->findOrFail($payment->getKey());

            $this->assertPaymentBelongsToOrder($lockedOrder, $lockedPayment);

            if ($lockedPayment->status === PaymentStatus::Paid) {
                throw ValidationException::withMessages([
                    'payment' => 'A paid payment cannot be rejected.',
                ]);
            }

            $cleanReason = trim($reason);
            if ($cleanReason === '') {
                throw ValidationException::withMessages([
                    'reason' => 'পেমেন্ট বাতিলের কারণ উল্লেখ করুন।',
                ]);
            }

            $payload = (array) $lockedPayment->provider_payload;
            if (filled($lockedPayment->provider_transaction_id)) {
                $payload['rejected_transaction_id'] = $lockedPayment->provider_transaction_id;
            }
            $payload['rejection'] = [
                'reason' => $cleanReason,
                'rejected_by_admin_id' => (int) $admin->getKey(),
                'rejected_at' => now()->toIso8601String(),
            ];

            $lockedPayment->forceFill([
                'status' => PaymentStatus::Failed,
                'provider_transaction_id' => null,
                'failed_at' => now(),
                'provider_payload' => $payload,
            ])->save();

            $this->paymentHistory(
                $lockedOrder,
                $admin,
                'পেমেন্ট বাতিল/অস্বীকৃত হয়েছে: '.$cleanReason,
                $lockedPayment,
            );

            return $this->refreshPaymentState($lockedOrder);
        }, attempts: 3);
    }

    /**
     * Mark an online gateway payment (e.g. bKash Merchant) as paid after API verification.
     *
     * @param  array<string, mixed>  $gatewayData
     */
    public function markGatewayPaid(
        OrderPayment $payment,
        array $gatewayData,
        bool $autoConfirmPendingOrder = true,
    ): Order {
        $refreshed = DB::transaction(function () use ($payment, $gatewayData): Order {
            /** @var OrderPayment $lockedPayment */
            $lockedPayment = OrderPayment::query()->lockForUpdate()->findOrFail($payment->getKey());
            /** @var Order $lockedOrder */
            $lockedOrder = Order::query()->lockForUpdate()->findOrFail($lockedPayment->order_id);

            if ($lockedPayment->status === PaymentStatus::Paid) {
                return $this->refreshPaymentState($lockedOrder);
            }

            $trxId = $this->normalizeNullable((string) ($gatewayData['trxID'] ?? ''));
            if ($trxId !== null) {
                $trxId = Str::limit($trxId, 120, '');
                $this->assertTransactionIdAvailable($lockedPayment->provider, $trxId, (int) $lockedPayment->getKey());
            }

            $payload = (array) $lockedPayment->provider_payload;
            $payload['gateway_execute'] = $gatewayData;
            if (! empty($gatewayData['customerMsisdn'])) {
                $payload['customer_msisdn'] = (string) $gatewayData['customerMsisdn'];
            }

            $lockedPayment->forceFill([
                'status' => PaymentStatus::Paid,
                'provider_transaction_id' => $trxId ?? $lockedPayment->provider_transaction_id,
                'paid_at' => now(),
                'failed_at' => null,
                'provider_payload' => $payload,
            ])->save();

            $trxNote = $trxId !== null ? " (TrxID: {$trxId})" : '';

            OrderStatusHistory::query()->create([
                'order_id' => $lockedOrder->getKey(),
                'from_status' => $lockedOrder->status,
                'to_status' => $lockedOrder->status,
                'note' => 'অনলাইন বিকাশ পেমেন্ট সফলভাবে সম্পন্ন হয়েছে'.$trxNote.'।',
                'is_customer_visible' => true,
                'metadata' => [
                    'type' => 'payment',
                    'payment_public_id' => $lockedPayment->public_id,
                    'payment_method' => $lockedPayment->method,
                    'amount' => $lockedPayment->amount,
                    'provider_transaction_id' => $trxId,
                ],
            ]);

            return $this->refreshPaymentState($lockedOrder);
        }, attempts: 3);

        if ($autoConfirmPendingOrder && $refreshed->status === OrderStatus::Pending) {
            try {
                $refreshed = app(OrderStatusService::class)->change(
                    $refreshed,
                    OrderStatus::Confirmed,
                    null,
                    'বিকাশ অনলাইন পেমেন্ট সফল হওয়ায় অর্ডারটি স্বয়ংক্রিয়ভাবে কনফার্ম করা হয়েছে।',
                );
            } catch (\Throwable) {
                // Keep paid state intact even if an edge transition condition prevents auto-confirm.
            }
        }

        return $refreshed->refresh()->load(['payments', 'items.preOrderConfiguration', 'statusHistories']);
    }

    /**
     * Mark an online gateway attempt as failed/cancelled without destroying the order.
     *
     * @param  array<string, mixed>  $gatewayData
     */
    public function markGatewayFailed(
        OrderPayment $payment,
        string $reason,
        array $gatewayData = [],
    ): Order {
        return DB::transaction(function () use ($payment, $reason, $gatewayData): Order {
            /** @var OrderPayment $lockedPayment */
            $lockedPayment = OrderPayment::query()->lockForUpdate()->findOrFail($payment->getKey());
            /** @var Order $lockedOrder */
            $lockedOrder = Order::query()->lockForUpdate()->findOrFail($lockedPayment->order_id);

            if ($lockedPayment->status === PaymentStatus::Paid) {
                return $this->refreshPaymentState($lockedOrder);
            }

            $payload = (array) $lockedPayment->provider_payload;
            $payload['gateway_failure'] = [
                'reason' => $reason,
                'data' => $gatewayData,
                'at' => now()->toIso8601String(),
            ];

            $lockedPayment->forceFill([
                'status' => PaymentStatus::Failed,
                'failed_at' => now(),
                'provider_payload' => $payload,
            ])->save();

            OrderStatusHistory::query()->create([
                'order_id' => $lockedOrder->getKey(),
                'from_status' => $lockedOrder->status,
                'to_status' => $lockedOrder->status,
                'note' => 'অনলাইন পেমেন্ট অসম্পূর্ণ: '.$reason,
                'is_customer_visible' => true,
                'metadata' => [
                    'type' => 'payment_failed',
                    'payment_public_id' => $lockedPayment->public_id,
                    'payment_method' => $lockedPayment->method,
                ],
            ]);

            return $this->refreshPaymentState($lockedOrder);
        }, attempts: 3);
    }

    /**
     * Record a subsequently collected amount (for example the remaining
     * pre-order balance). The external collection itself remains the payment
     * provider's responsibility; this records the verified result.
     */
    public function record(
        Order $order,
        Admin $admin,
        PaymentMethod $method,
        string $amount,
        ?string $transactionId,
        ?string $reference,
        ?string $note,
    ): Order {
        return DB::transaction(function () use (
            $order,
            $admin,
            $method,
            $amount,
            $transactionId,
            $reference,
            $note,
        ): Order {
            /** @var Order $lockedOrder */
            $lockedOrder = Order::query()
                ->with('payments')
                ->lockForUpdate()
                ->findOrFail($order->getKey());

            $this->assertOrderAcceptsPayment($lockedOrder);

            $amountMinor = Money::toMinor($amount);
            if ($amountMinor < 1) {
                throw ValidationException::withMessages([
                    'amount' => 'Payment amount must be greater than zero.',
                ]);
            }

            $paidMinor = $this->paidMinor($lockedOrder);
            $grandTotalMinor = Money::toMinor($lockedOrder->grand_total);
            $outstandingMinor = max(0, $grandTotalMinor - $paidMinor);

            if ($outstandingMinor < 1) {
                throw ValidationException::withMessages([
                    'amount' => 'This order has no outstanding balance.',
                ]);
            }

            if ($amountMinor > $outstandingMinor) {
                throw ValidationException::withMessages([
                    'amount' => 'Payment amount cannot exceed the current outstanding balance of '
                        .$lockedOrder->currency.' '.Money::fromMinor($outstandingMinor).'.',
                ]);
            }

            $transactionId = $this->normalizeNullable($transactionId);
            $reference = $this->normalizeNullable($reference);
            $provider = $method->value;

            if ($method !== PaymentMethod::CashOnDelivery && $transactionId === null && $reference === null) {
                throw ValidationException::withMessages([
                    'provider_transaction_id' => 'Provide a provider transaction ID or reference for a non-COD payment.',
                ]);
            }

            $this->assertTransactionIdAvailable($provider, $transactionId);

            $payment = $lockedOrder->payments()->create([
                'provider' => $provider,
                'method' => $method->value,
                'status' => PaymentStatus::Paid,
                'currency' => $lockedOrder->currency,
                'amount' => Money::fromMinor($amountMinor),
                'provider_transaction_id' => $transactionId,
                'provider_reference' => $reference,
                'provider_payload' => [
                    'recorded_manually' => true,
                    'recorded_by_admin_id' => (int) $admin->getKey(),
                    'note' => $this->normalizeNullable($note),
                ],
                'paid_at' => now(),
            ]);

            $this->paymentHistory(
                $lockedOrder,
                $admin,
                'Additional payment recorded by administrator.',
                $payment,
            );

            return $this->refreshPaymentState($lockedOrder);
        }, attempts: 3);
    }

    private function assertPaymentBelongsToOrder(Order $order, OrderPayment $payment): void
    {
        if ((int) $payment->order_id !== (int) $order->getKey()) {
            throw ValidationException::withMessages([
                'payment' => 'The selected payment does not belong to this order.',
            ]);
        }
    }

    private function assertOrderAcceptsPayment(Order $order): void
    {
        if (in_array($order->status, [OrderStatus::Cancelled, OrderStatus::Refunded], true)) {
            throw ValidationException::withMessages([
                'payment' => 'Payments cannot be recorded against a cancelled or refunded order.',
            ]);
        }
    }

    private function assertTransactionIdAvailable(
        string $provider,
        ?string $transactionId,
        ?int $ignorePaymentId = null,
    ): void {
        if ($transactionId === null) {
            return;
        }

        $exists = OrderPayment::query()
            ->where('provider', $provider)
            ->where('provider_transaction_id', $transactionId)
            ->when(
                $ignorePaymentId !== null,
                static fn ($query) => $query->where('id', '!=', $ignorePaymentId),
            )
            ->exists();

        if ($exists) {
            throw ValidationException::withMessages([
                'provider_transaction_id' => 'This provider transaction ID has already been recorded.',
            ]);
        }
    }

    public function refreshPaymentState(Order $order): Order
    {
        $order->load('payments');
        $paidMinor = $this->paidMinor($order);
        $grandTotalMinor = Money::toMinor($order->grand_total);
        $outstandingMinor = max(0, $grandTotalMinor - $paidMinor);

        $latestNonWallet = $order->payments
            ->where('method', '!=', PaymentMethod::Wallet->value)
            ->sortByDesc('id')
            ->first();

        $paymentStatus = match (true) {
            $paidMinor >= $grandTotalMinor && $grandTotalMinor > 0 => PaymentStatus::Paid,
            $paidMinor > 0 => PaymentStatus::PartiallyPaid,
            $latestNonWallet instanceof OrderPayment && $latestNonWallet->status === PaymentStatus::Failed => PaymentStatus::Failed,
            $latestNonWallet instanceof OrderPayment && $latestNonWallet->status === PaymentStatus::Pending => PaymentStatus::Pending,
            default => PaymentStatus::Unpaid,
        };

        $order->forceFill([
            'payment_status' => $paymentStatus,
            'balance_due' => Money::fromMinor($outstandingMinor),
            'version' => $order->version + 1,
        ])->save();

        return $order->refresh()->load(['payments', 'items.preOrderConfiguration', 'statusHistories']);
    }

    private function paidMinor(Order $order): int
    {
        return (int) $order->payments
            ->filter(static fn (OrderPayment $payment): bool => $payment->status === PaymentStatus::Paid)
            ->sum(static fn (OrderPayment $payment): int => Money::toMinor($payment->amount));
    }

    private function paymentHistory(
        Order $order,
        Admin $admin,
        string $note,
        OrderPayment $payment,
    ): void {
        OrderStatusHistory::query()->create([
            'order_id' => $order->getKey(),
            'from_status' => $order->status,
            'to_status' => $order->status,
            'actor_type' => $admin->getMorphClass(),
            'actor_id' => $admin->getKey(),
            'note' => $note,
            'is_customer_visible' => true,
            'metadata' => [
                'type' => 'payment',
                'payment_public_id' => $payment->public_id,
                'payment_method' => $payment->method,
                'amount' => $payment->amount,
                'provider_transaction_id' => $payment->provider_transaction_id,
            ],
        ]);
    }

    private function normalizeNullable(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $value = trim($value);

        return $value === '' ? null : $value;
    }
}

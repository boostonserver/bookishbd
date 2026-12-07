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
    ): Order {
        return DB::transaction(function () use ($order, $payment, $admin, $transactionId, $reference): Order {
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

            $transactionId = $this->normalizeNullable($transactionId);
            $reference = $this->normalizeNullable($reference);

            if ($lockedPayment->method !== PaymentMethod::CashOnDelivery->value && $transactionId === null && $reference === null) {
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
                'provider_payload' => array_merge((array) $lockedPayment->provider_payload, [
                    'verified_manually' => true,
                    'verified_by_admin_id' => (int) $admin->getKey(),
                    'verified_at' => now()->toIso8601String(),
                ]),
            ])->save();

            $this->paymentHistory(
                $lockedOrder,
                $admin,
                'Payment verified by administrator.',
                $lockedPayment,
            );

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

    private function refreshPaymentState(Order $order): Order
    {
        $order->load('payments');
        $paidMinor = $this->paidMinor($order);
        $grandTotalMinor = Money::toMinor($order->grand_total);
        $outstandingMinor = max(0, $grandTotalMinor - $paidMinor);

        $paymentStatus = match (true) {
            $paidMinor >= $grandTotalMinor && $grandTotalMinor > 0 => PaymentStatus::Paid,
            $paidMinor > 0 => PaymentStatus::PartiallyPaid,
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

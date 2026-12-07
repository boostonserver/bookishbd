<?php

declare(strict_types=1);

namespace App\Services\Orders;

use App\Enums\FulfillmentStatus;
use App\Enums\InventoryMovementType;
use App\Enums\OrderLineType;
use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Enums\PreOrderFulfillmentStatus;
use App\Exceptions\InvalidOrderTransitionException;
use App\Models\InventoryMovement;
use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Models\Product;
use App\Services\PreOrder\PreOrderService;
use App\Support\Money;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

final class OrderStatusService
{
    /** @var array<string,list<string>> */
    private const TRANSITIONS = [
        'pending' => ['confirmed', 'cancelled'],
        'confirmed' => ['processing', 'cancelled'],
        'processing' => ['packed', 'cancelled'],
        'packed' => ['shipped', 'cancelled'],
        'shipped' => ['delivered'],
        'delivered' => ['refunded'],
        'cancelled' => [],
        'refunded' => [],
    ];

    public function __construct(private readonly PreOrderService $preOrders)
    {
    }

    public function change(
        Order $order,
        OrderStatus $to,
        ?Model $actor = null,
        ?string $note = null,
        array $extra = []
    ): Order {
        return DB::transaction(function () use ($order, $to, $actor, $note, $extra): Order {
            /** @var Order $locked */
            $locked = Order::query()
                ->with(['items.preOrderConfiguration', 'payments'])
                ->lockForUpdate()
                ->findOrFail($order->id);
            $from = $locked->status;

            if ($from === $to) {
                $locked->forceFill([
                    'admin_note' => $extra['admin_note'] ?? $locked->admin_note,
                    'courier_name' => $extra['courier_name'] ?? $locked->courier_name,
                    'tracking_code' => $extra['tracking_code'] ?? $locked->tracking_code,
                    'version' => $locked->version + 1,
                ])->save();

                if ($note !== null && trim($note) !== '') {
                    $this->history($locked, $from, $to, $actor, $note, $extra, ['type' => 'status_note']);
                }

                return $locked->refresh()->load(['items', 'statusHistories', 'payments']);
            }

            if (! in_array($to->value, self::TRANSITIONS[$from->value] ?? [], true)) {
                throw new InvalidOrderTransitionException("Cannot move order from {$from->value} to {$to->value}.");
            }

            $paymentAdjustment = null;
            if ($to === OrderStatus::Cancelled) {
                $paymentAdjustment = $this->assertCancellationAllowed($locked, $extra);
                $this->releaseInventoryAndAllocations($locked);
            }

            if (
                $to === OrderStatus::Shipped
                && $locked->payment_method !== PaymentMethod::CashOnDelivery
                && ! $this->canShipOrderWithAdvancePayment($locked)
            ) {
                throw new InvalidOrderTransitionException('Prepaid orders cannot be shipped until payment is verified.');
            }

            $changes = [
                'status' => $to,
                'version' => $locked->version + 1,
                'admin_note' => $extra['admin_note'] ?? $locked->admin_note,
                'courier_name' => $extra['courier_name'] ?? $locked->courier_name,
                'tracking_code' => $extra['tracking_code'] ?? $locked->tracking_code,
            ];

            $now = now();
            if ($to === OrderStatus::Confirmed) {
                $changes['confirmed_at'] = $now;
                if ($locked->contains_preorder) {
                    $changes['preorder_fulfillment_status'] = PreOrderFulfillmentStatus::Approved->value;
                }
            } elseif ($to === OrderStatus::Processing) {
                $changes['fulfillment_status'] = FulfillmentStatus::Processing;
            } elseif ($to === OrderStatus::Shipped) {
                $changes['shipped_at'] = $now;
                $changes['fulfillment_status'] = FulfillmentStatus::Processing;
            } elseif ($to === OrderStatus::Delivered) {
                $changes['delivered_at'] = $now;
                $changes['fulfillment_status'] = FulfillmentStatus::Fulfilled;
                if ($locked->contains_preorder) {
                    $changes['preorder_fulfillment_status'] = PreOrderFulfillmentStatus::Released->value;
                }
                if ($locked->payment_method === PaymentMethod::CashOnDelivery) {
                    $changes['payment_status'] = PaymentStatus::Paid;
                    $locked->payments()->where('method', PaymentMethod::CashOnDelivery->value)->update([
                        'status' => PaymentStatus::Paid->value,
                        'paid_at' => $now,
                        'updated_at' => $now,
                    ]);
                }
            } elseif ($to === OrderStatus::Cancelled) {
                $changes['cancelled_at'] = $now;
                $changes['fulfillment_status'] = FulfillmentStatus::Unfulfilled;
                if ($locked->contains_preorder) {
                    $changes['preorder_fulfillment_status'] = PreOrderFulfillmentStatus::Cancelled->value;
                }

                if (in_array($locked->payment_status, [
                    PaymentStatus::Paid,
                    PaymentStatus::PartiallyPaid,
                ], true)) {
                    $changes['payment_status'] = PaymentStatus::RefundPending;
                    $changes['metadata'] = array_merge((array) $locked->metadata, [
                        'preorder_cancellation_adjustment' => $paymentAdjustment,
                    ]);
                    $locked->payments()
                        ->whereIn('status', [
                            PaymentStatus::Paid->value,
                            PaymentStatus::PartiallyPaid->value,
                        ])
                        ->update([
                            'status' => PaymentStatus::RefundPending->value,
                            'updated_at' => $now,
                        ]);
                } else {
                    $changes['payment_status'] = PaymentStatus::Cancelled;
                    $locked->payments()
                        ->whereIn('status', [PaymentStatus::Pending->value, PaymentStatus::Unpaid->value])
                        ->update([
                            'status' => PaymentStatus::Cancelled->value,
                            'updated_at' => $now,
                        ]);
                }
            } elseif ($to === OrderStatus::Refunded) {
                $changes['payment_status'] = PaymentStatus::Refunded;
                $locked->payments()->whereIn('status', [
                    PaymentStatus::Paid->value,
                    PaymentStatus::PartiallyPaid->value,
                    PaymentStatus::RefundPending->value,
                    PaymentStatus::PartiallyRefunded->value,
                ])->update([
                    'status' => PaymentStatus::Refunded->value,
                    'refunded_at' => $now,
                    'updated_at' => $now,
                ]);
            }

            $locked->forceFill($changes)->save();

            if ($locked->contains_preorder && $to === OrderStatus::Confirmed) {
                $this->preOrders->notifyOrderStatusAfterCommit($locked, 'approved');
            } elseif ($locked->contains_preorder && $to === OrderStatus::Cancelled) {
                $this->preOrders->notifyOrderStatusAfterCommit($locked, 'cancelled');
            }

            if ($to === OrderStatus::Delivered) {
                app(\App\Services\Points\PointService::class)->awardPointsForOrder($locked);
            } elseif ($to === OrderStatus::Cancelled || $to === OrderStatus::Refunded) {
                app(\App\Services\Points\PointService::class)->refundPointsForOrder($locked);
            }

            $this->history(
                $locked,
                $from,
                $to,
                $actor,
                $note,
                $extra,
                array_filter([
                    'courier_name' => $extra['courier_name'] ?? null,
                    'tracking_code' => $extra['tracking_code'] ?? null,
                    'payment_adjustment' => $paymentAdjustment,
                ]),
            );

            return $locked->refresh()->load(['items', 'statusHistories', 'payments']);
        }, 5);
    }

    private function canShipOrderWithAdvancePayment(Order $order): bool
    {
        if ($order->payment_status === PaymentStatus::Paid) {
            return true;
        }

        $isPreOrderAdvanceOption = $order->contains_preorder
            && (($order->metadata['pricing']['pre_order_payment_option'] ?? 'full') === 'advance');

        if (! $isPreOrderAdvanceOption || $order->payment_status !== PaymentStatus::PartiallyPaid) {
            return false;
        }

        return ! $order->payments->contains(
            static fn ($payment): bool => $payment->method !== PaymentMethod::CashOnDelivery->value
                && ! in_array($payment->status, [
                    PaymentStatus::Paid,
                    PaymentStatus::Cancelled,
                    PaymentStatus::Failed,
                ], true)
        );
    }

    /** @return array<string,mixed>|null */
    private function assertCancellationAllowed(Order $order, array $extra): ?array
    {
        $customerInitiated = (bool) ($extra['customer_initiated'] ?? false);
        $forcePreOrderCancellation = (bool) ($extra['force_preorder_cancellation'] ?? false);

        if ($customerInitiated && ! $order->contains_preorder) {
            throw new InvalidOrderTransitionException(
                'Customer self-cancellation is available only for orders containing pre-order items.'
            );
        }

        if (! $order->contains_preorder) {
            if (in_array($order->payment_status, [PaymentStatus::Paid, PaymentStatus::PartiallyPaid], true)) {
                throw new InvalidOrderTransitionException(
                    'Paid regular orders must use the refund workflow instead of direct cancellation.'
                );
            }

            return null;
        }

        /*
         * Customer cancellation policy applies regardless of whether an advance
         * has already been paid. Admins are also subject to the policy for paid
         * pre-orders unless they explicitly use the audited force override.
         */
        $hasCollectedPayment = in_array($order->payment_status, [
            PaymentStatus::Paid,
            PaymentStatus::PartiallyPaid,
        ], true);

        if ($customerInitiated || $hasCollectedPayment) {
            foreach ($order->items as $item) {
                if ($item->line_type !== OrderLineType::PreOrder->value) {
                    continue;
                }

                $configuration = $item->preOrderConfiguration;

                if ($configuration === null) {
                    throw new InvalidOrderTransitionException(
                        "Pre-order configuration is unavailable for {$item->name}."
                    );
                }

                if (! $forcePreOrderCancellation) {
                    if (! $configuration->allow_customer_cancellation) {
                        throw new InvalidOrderTransitionException(
                            "Pre-order item {$item->name} does not allow cancellation."
                        );
                    }

                    if ($configuration->cancellation_until?->isPast()) {
                        throw new InvalidOrderTransitionException(
                            "Cancellation deadline has passed for {$item->name}."
                        );
                    }
                }
            }
        }

        if (! $hasCollectedPayment) {
            return null;
        }

        $feeMinor = 0;

        foreach ($order->items as $item) {
            if ($item->line_type !== OrderLineType::PreOrder->value) {
                continue;
            }

            $configuration = $item->preOrderConfiguration;

            if ($configuration === null) {
                continue;
            }

            $basisPoints = (int) round((float) $configuration->cancellation_fee_percentage * 100);
            $feeMinor += Money::percentage(
                Money::toMinor($item->required_payment_amount),
                $basisPoints
            );
        }

        $paidMinor = $order->payments
            ->filter(static fn ($payment): bool => in_array($payment->status, [
                PaymentStatus::Paid,
                PaymentStatus::PartiallyPaid,
            ], true))
            ->sum(static fn ($payment): int => Money::toMinor($payment->amount));
        $paidMinor = (int) $paidMinor;
        $feeMinor = min($feeMinor, $paidMinor);

        return [
            'paid_amount' => Money::fromMinor($paidMinor),
            'cancellation_fee' => Money::fromMinor($feeMinor),
            'refund_due' => Money::fromMinor(max(0, $paidMinor - $feeMinor)),
            'status' => PaymentStatus::RefundPending->value,
            'note' => 'Refund remains pending until the payment provider/admin completes the actual refund.',
        ];
    }

    private function releaseInventoryAndAllocations(Order $order): void
    {
        if ($order->inventory_released_at !== null) {
            return;
        }

        $movements = InventoryMovement::query()
            ->where('order_id', $order->id)
            ->where('type', InventoryMovementType::OrderPlaced->value)
            ->where('quantity_delta', '<', 0)
            ->get();

        $restoreByProduct = $movements
            ->groupBy('product_id')
            ->map(fn ($group): int => abs((int) $group->sum('quantity_delta')))
            ->filter(fn (int $quantity): bool => $quantity > 0);

        $products = Product::query()
            ->whereIn('id', $restoreByProduct->keys()->all())
            ->orderBy('id')
            ->lockForUpdate()
            ->get()
            ->keyBy('id');

        foreach ($restoreByProduct as $productId => $quantity) {
            /** @var Product|null $product */
            $product = $products->get((int) $productId);
            if ($product === null) {
                continue;
            }

            $before = (int) $product->stock_quantity;
            $after = $before + $quantity;
            $product->forceFill([
                'stock_quantity' => $after,
                'version' => $product->version + 1,
            ])->save();

            InventoryMovement::query()->create([
                'product_id' => $product->id,
                'order_id' => $order->id,
                'order_item_id' => null,
                'type' => InventoryMovementType::OrderCancelled,
                'quantity_delta' => $quantity,
                'quantity_before' => $before,
                'quantity_after' => $after,
                'reference' => $order->order_number,
                'metadata' => ['source' => 'order_cancellation_reversal'],
            ]);
        }

        foreach ($order->items as $item) {
            if (
                $item->line_type === OrderLineType::PreOrder->value
                && $item->preOrderConfiguration !== null
            ) {
                $this->preOrders->releaseAllocation($item->preOrderConfiguration, (int) $item->quantity);
            }
        }

        $order->forceFill(['inventory_released_at' => now()])->save();
    }

    /** @param array<string,mixed> $metadata */
    private function history(
        Order $order,
        OrderStatus $from,
        OrderStatus $to,
        ?Model $actor,
        ?string $note,
        array $extra,
        array $metadata,
    ): void {
        OrderStatusHistory::query()->create([
            'order_id' => $order->id,
            'from_status' => $from,
            'to_status' => $to,
            'actor_type' => $actor?->getMorphClass(),
            'actor_id' => $actor?->getKey(),
            'note' => $note,
            'is_customer_visible' => (bool) ($extra['is_customer_visible'] ?? true),
            'metadata' => $metadata,
        ]);
    }
}

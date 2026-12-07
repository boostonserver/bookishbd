<?php

namespace App\Repositories\Order;

use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Support\BangladeshPhone;
use Carbon\CarbonImmutable;
use Illuminate\Contracts\Pagination\CursorPaginator;
use Illuminate\Database\Eloquent\Builder;

final class EloquentOrderRepository implements OrderRepositoryInterface
{
    public function cursorPaginateForAdmin(
        array $filters,
        int $perPage = 30
    ): CursorPaginator {
        $query = Order::query()->select([
            'id',
            'public_id',
            'order_number',
            'customer_id',
            'status',
            'payment_status',
            'payment_method',
            'order_kind',
            'contains_combo',
            'contains_preorder',
            'preorder_fulfillment_status',
            'amount_due_now',
            'balance_due',
            'customer_name',
            'customer_phone',
            'customer_email',
            'points_awarded',
            'points_amount',
            'grand_total',
            'currency',
            'item_count',
            'placed_at',
        ])->with([
            'customer:id,name,phone,email,point_balance',
            'payments:id,order_id,method,status,provider_transaction_id,provider_reference',
        ]);

        $query
            ->when(
                $filters['status'] ?? null,
                fn (Builder $query, string $status): Builder => $query->where('status', $status)
            )
            ->when(
                $filters['payment_status'] ?? null,
                function (Builder $query, string $status): Builder {
                    if ($status === 'pending_verification') {
                        return $query
                            ->where('payment_status', PaymentStatus::Pending->value)
                            ->whereIn('payment_method', [
                                PaymentMethod::BkashPersonal->value,
                                PaymentMethod::BankTransfer->value,
                            ]);
                    }

                    return $query->where('payment_status', $status);
                }
            )
            ->when(
                $filters['payment_method'] ?? null,
                fn (Builder $query, string $method): Builder => $query->where('payment_method', $method)
            )
            ->when(
                $filters['customer_type'] ?? null,
                function (Builder $query, string $type): Builder {
                    if ($type === 'registered') {
                        return $query->whereNotNull('customer_id');
                    }
                    if ($type === 'guest') {
                        return $query->whereNull('customer_id');
                    }
                    return $query;
                }
            )
            ->when(
                $filters['order_kind'] ?? null,
                function (Builder $query, string $kind): Builder {
                    if ($kind === 'preorder') {
                        return $query->where('contains_preorder', true);
                    }
                    if ($kind === 'regular') {
                        return $query->where('contains_preorder', false);
                    }
                    return $query->where('order_kind', $kind);
                }
            )
            ->when(
                $filters['date_from'] ?? null,
                fn (Builder $query, string $date): Builder => $query->where(
                    'placed_at',
                    '>=',
                    CarbonImmutable::parse($date)->startOfDay()
                )
            )
            ->when(
                $filters['date_to'] ?? null,
                fn (Builder $query, string $date): Builder => $query->where(
                    'placed_at',
                    '<',
                    CarbonImmutable::parse($date)->addDay()->startOfDay()
                )
            )
            ->when(
                $filters['search'] ?? null,
                function (Builder $query, string $search): void {
                    $term = trim($search);

                    $query->where(function (Builder $nested) use ($term): void {
                        $nested
                            ->where('order_number', 'like', $term.'%')
                            ->orWhere('customer_phone', 'like', $term.'%')
                            ->orWhere('customer_email', $term)
                            ->orWhere('public_id', $term);
                    });
                }
            );

        return $query
            ->orderByDesc('placed_at')
            ->orderByDesc('id')
            ->cursorPaginate(min(max($perPage, 10), 100))
            ->withQueryString();
    }

    public function findByIdempotencyKey(string $key): ?Order
    {
        return Order::query()
            ->where('idempotency_key', $key)
            ->first();
    }

    public function findForTracking(
        string $orderNumber,
        string $phone
    ): ?Order {
        $normalizedOrderNumber = mb_strtoupper(trim($orderNumber));
        $phoneCandidates = BangladeshPhone::lookupCandidates($phone);

        if ($normalizedOrderNumber === '' || $phoneCandidates === []) {
            return null;
        }

        return Order::query()
            ->select([
                'id',
                'public_id',
                'order_number',
                'status',
                'order_kind',
                'contains_preorder',
                'preorder_fulfillment_status',
                'amount_due_now',
                'balance_due',
                'customer_name',
                'customer_phone',
                'courier_name',
                'tracking_code',
                'placed_at',
            ])
            ->with([
                'statusHistories' => fn ($query) => $query
                    ->select([
                        'id',
                        'order_id',
                        'from_status',
                        'to_status',
                        'note',
                        'created_at',
                    ])
                    ->where('is_customer_visible', true)
                    ->orderBy('created_at')
                    ->orderBy('id'),
            ])
            ->where('order_number', $normalizedOrderNumber)
            ->whereIn('customer_phone', $phoneCandidates)
            ->first();
    }

    public function findByPublicId(string $publicId): Order
    {
        return Order::query()
            ->where('public_id', $publicId)
            ->firstOrFail();
    }

    public function create(array $attributes): Order
    {
        return Order::query()->create($attributes);
    }
}

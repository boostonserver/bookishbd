<?php

declare(strict_types=1);

namespace App\Services\PreOrder;

use App\Enums\PreOrderPaymentRule;
use App\Enums\PreOrderStatus;
use App\Exceptions\CheckoutException;
use App\Models\Order;
use App\Models\PreOrderConfiguration;
use App\Models\Product;
use App\Notifications\PreOrderStatusNotification;
use App\Services\SettingService;
use App\Support\Money;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Validation\ValidationException;

final class PreOrderService
{
    public function __construct(private readonly SettingService $settings)
    {
    }

    public function globallyEnabled(): bool
    {
        return (bool) $this->settings->get('preorder_enabled', true);
    }

    /** @return Collection<int, Product> */
    public function homepage(int $limit = 2): Collection
    {
        return $this->storefrontQuery()
            ->limit(max(1, min($limit, 8)))
            ->get();
    }

    /** @return LengthAwarePaginator<Product> */
    public function paginate(int $perPage = 24): LengthAwarePaginator
    {
        return $this->storefrontQuery()
            ->paginate(max(1, min($perPage, 36)))
            ->withQueryString();
    }

    private function storefrontQuery(): Builder
    {
        $this->releaseExpiredThrottled();

        $query = Product::query()
            ->published()
            ->with([
                'primaryImage:id,product_id,disk,path,alt_text,is_primary,sort_order',
                'categories:id,name,slug',
                'authors:id,name,name_bn,slug',
                'preOrderConfiguration',
            ]);

        if (! $this->globallyEnabled()) {
            return $query->whereRaw('1 = 0');
        }

        $statuses = [
            PreOrderStatus::Scheduled->value,
            PreOrderStatus::Active->value,
            PreOrderStatus::Delayed->value,
        ];

        $query->whereHas('preOrderConfiguration', static function (Builder $configurationQuery) use ($statuses): void {
            $configurationQuery
                ->whereIn('status', $statuses)
                ->where(static fn (Builder $query): Builder => $query
                    ->whereNull('starts_at')
                    ->orWhere('starts_at', '<=', now()))
                ->where(static fn (Builder $query): Builder => $query
                    ->whereNull('ends_at')
                    ->orWhere('ends_at', '>=', now()));
        });

        $releaseDate = PreOrderConfiguration::query()
            ->select('expected_release_at')
            ->whereColumn('product_id', 'products.id')
            ->limit(1);

        return $query
            ->orderByDesc('is_featured')
            ->orderByRaw('CASE WHEN ('. $releaseDate->toSql() .') IS NULL THEN 1 ELSE 0 END', $releaseDate->getBindings())
            ->orderBy($releaseDate)
            ->orderByDesc('published_at')
            ->orderByDesc('id');
    }

    public function isPreOrder(Product $product): bool
    {
        $configuration = $product->relationLoaded('preOrderConfiguration')
            ? $product->preOrderConfiguration
            : $product->preOrderConfiguration()->first();

        if ($configuration === null || $configuration->status === PreOrderStatus::Ended) {
            return false;
        }

        if ($configuration->shouldAutoConvertToRegular()) {
            $this->convertConfigurationToRegular($configuration);
            $product->setRelation('preOrderConfiguration', $configuration);

            return false;
        }

        // "Ended" is the explicit switch back to normal product sales.
        // Every other non-expired pre-order state (draft/paused/cancelled)
        // remains classified as pre-order so it never silently falls through.
        return true;
    }

    public function releaseExpiredThrottled(): void
    {
        if (! Cache::add('preorder:auto_release_tick', 1, now()->addMinutes(2))) {
            return;
        }

        $this->releaseExpired();
    }

    public function releaseExpired(): int
    {
        $now = now();

        $expired = PreOrderConfiguration::query()
            ->where('auto_convert_to_regular', true)
            ->where(function (Builder $query) use ($now): void {
                $query->where('status', PreOrderStatus::Released->value)
                    ->orWhere(function (Builder $windowQuery) use ($now): void {
                        $windowQuery->whereIn('status', [
                            PreOrderStatus::Scheduled->value,
                            PreOrderStatus::Active->value,
                            PreOrderStatus::Delayed->value,
                            PreOrderStatus::Ready->value,
                        ])
                        ->where(function (Builder $datePresence): void {
                            $datePresence->whereNotNull('ends_at')
                                ->orWhereNotNull('expected_release_at');
                        })
                        ->where(function (Builder $endsQuery) use ($now): void {
                            $endsQuery->whereNull('ends_at')
                                ->orWhere('ends_at', '<=', $now);
                        })
                        ->where(function (Builder $releaseQuery) use ($now): void {
                            $releaseQuery->whereNull('expected_release_at')
                                ->orWhere('expected_release_at', '<=', $now);
                        });
                    });
            })
            ->get();

        if ($expired->isEmpty()) {
            return 0;
        }

        $converted = 0;

        DB::transaction(function () use ($expired, &$converted): void {
            foreach ($expired as $configuration) {
                $locked = PreOrderConfiguration::query()
                    ->lockForUpdate()
                    ->find($configuration->getKey());

                if ($locked === null || ! $locked->shouldAutoConvertToRegular()) {
                    continue;
                }

                $locked->forceFill([
                    'status' => PreOrderStatus::Ended,
                    'version' => $locked->version + 1,
                ])->save();

                $converted++;
            }
        }, attempts: 3);

        if ($converted > 0) {
            $this->invalidateCatalogCaches();
        }

        return $converted;
    }

    private function convertConfigurationToRegular(PreOrderConfiguration $configuration): void
    {
        $updated = DB::transaction(function () use ($configuration): ?PreOrderConfiguration {
            $locked = PreOrderConfiguration::query()
                ->lockForUpdate()
                ->find($configuration->getKey());

            if ($locked === null || ! $locked->shouldAutoConvertToRegular()) {
                return $locked;
            }

            $locked->forceFill([
                'status' => PreOrderStatus::Ended,
                'version' => $locked->version + 1,
            ])->save();

            return $locked;
        }, attempts: 3);

        if ($updated !== null) {
            $configuration->forceFill($updated->getAttributes());
            $configuration->syncOriginal();
            $this->invalidateCatalogCaches();
        }
    }

    private function invalidateCatalogCaches(): void
    {
        Cache::increment(config('catalog.cache_version_key', 'catalog:products:version'));
        Cache::increment('catalog:version');
        Cache::forget('storefront:homepage:catalog:v4');
        Cache::forget('storefront:homepage:catalog:v5');
        Cache::forget('storefront:catalog:latest_product_ids:10');
        Cache::forget('storefront:catalog:latest_product_ids:12');
    }

    public function acceptsOrders(PreOrderConfiguration $configuration): bool
    {
        if (! $configuration->status->acceptsOrders()) {
            return false;
        }

        $now = now();

        if ($configuration->starts_at !== null && $configuration->starts_at->isFuture()) {
            return false;
        }

        if ($configuration->ends_at !== null && $configuration->ends_at->isPast()) {
            return false;
        }

        return true;
    }

    public function maximumPurchasable(
        Product $product,
        ?int $customerId = null,
        ?string $customerEmail = null,
        ?string $customerPhone = null,
    ): int
    {
        $configuration = $product->preOrderConfiguration;

        if (! $this->globallyEnabled() || $configuration === null || ! $this->acceptsOrders($configuration)) {
            return 0;
        }

        $globalLimit = $configuration->maximum_quantity === null
            ? PHP_INT_MAX
            : max(0, $configuration->maximum_quantity - $configuration->allocated_quantity);

        $customerLimit = $configuration->customer_purchase_limit;
        if ($customerLimit === null) {
            $customerLimit = (int) $this->settings->get('preorder_default_customer_limit', 0);
            $customerLimit = $customerLimit > 0 ? $customerLimit : null;
        }

        if ($customerLimit !== null) {
            $customerEmail = $this->normalizeNullableIdentity($customerEmail);
            $customerPhone = $this->normalizeNullableIdentity($customerPhone);

            if ($customerId !== null || $customerEmail !== null || $customerPhone !== null) {
                $alreadyOrdered = (int) $configuration->orderItems()
                    ->whereHas('order', static function ($query) use (
                        $customerId,
                        $customerEmail,
                        $customerPhone,
                    ): void {
                        $query->whereNotIn('status', ['cancelled', 'refunded']);

                        if ($customerId !== null) {
                            $query->where('customer_id', $customerId);
                            return;
                        }

                        // Guest limits are enforced by checkout identity. The
                        // product configuration row is locked during reserve(),
                        // so concurrent guest checkouts for this product are
                        // serialized before this aggregate is evaluated.
                        $query->whereNull('customer_id')
                            ->where(function ($identityQuery) use ($customerEmail, $customerPhone): void {
                                if ($customerPhone !== null) {
                                    $identityQuery->where('customer_phone', $customerPhone);
                                }

                                if ($customerEmail !== null) {
                                    $method = $customerPhone === null ? 'whereRaw' : 'orWhereRaw';
                                    $identityQuery->{$method}(
                                        'LOWER(customer_email) = ?',
                                        [mb_strtolower($customerEmail)]
                                    );
                                }
                            });
                    })
                    ->sum('quantity');

                $customerLimit = max(0, $customerLimit - $alreadyOrdered);
            }
        }

        $lineLimit = max(1, (int) config('orders.checkout.max_quantity_per_item', 20));

        return max(0, min($lineLimit, $globalLimit, $customerLimit ?? PHP_INT_MAX));
    }

    public function assertPurchasable(
        Product $product,
        int $quantity,
        ?int $customerId = null,
        ?string $customerEmail = null,
        ?string $customerPhone = null,
    ): void
    {
        if (! $this->globallyEnabled()) {
            throw new CheckoutException('Pre-order is currently disabled.', [
                'items' => ['Pre-order ordering is temporarily disabled.'],
            ]);
        }

        $configuration = $product->preOrderConfiguration;

        if ($configuration === null || ! $this->acceptsOrders($configuration)) {
            throw new CheckoutException("{$product->name} is not currently available for pre-order.", [
                'items' => ["{$product->name} is not currently accepting pre-orders."],
            ]);
        }

        $maximum = $this->maximumPurchasable(
            $product,
            $customerId,
            $customerEmail,
            $customerPhone,
        );

        if ($quantity < 1 || $quantity > $maximum) {
            throw new CheckoutException("{$product->name} pre-order quantity is unavailable.", [
                'items' => ["You can currently pre-order up to {$maximum} unit(s) of {$product->name}."],
            ]);
        }
    }

    public function reserve(
        Product $product,
        int $quantity,
        ?int $customerId = null,
        ?string $customerEmail = null,
        ?string $customerPhone = null,
    ): PreOrderConfiguration
    {
        /** @var PreOrderConfiguration $configuration */
        $configuration = PreOrderConfiguration::query()
            ->where('product_id', $product->getKey())
            ->lockForUpdate()
            ->firstOrFail();

        $product->setRelation('preOrderConfiguration', $configuration);
        $this->assertPurchasable(
            $product,
            $quantity,
            $customerId,
            $customerEmail,
            $customerPhone,
        );

        $configuration->forceFill([
            'allocated_quantity' => $configuration->allocated_quantity + $quantity,
            'version' => $configuration->version + 1,
        ])->save();

        return $configuration;
    }

    public function releaseAllocation(PreOrderConfiguration $configuration, int $quantity): void
    {
        /** @var PreOrderConfiguration $locked */
        $locked = PreOrderConfiguration::query()->lockForUpdate()->findOrFail($configuration->id);
        $locked->forceFill([
            'allocated_quantity' => max(0, $locked->allocated_quantity - max(0, $quantity)),
            'version' => $locked->version + 1,
        ])->save();
    }

    public function productAdvanceMinor(PreOrderConfiguration $configuration, int $productSubtotalMinor): int
    {
        $rule = $configuration->payment_rule;

        return match ($rule) {
            PreOrderPaymentRule::DeliveryOnly => 0,
            PreOrderPaymentRule::FixedAdvance => min(
                $productSubtotalMinor,
                Money::toMinor(
                    $configuration->fixed_advance_amount
                        ?? $this->settings->get('preorder_default_advance_fixed', '0.00')
                )
            ),
            PreOrderPaymentRule::Percentage => min(
                $productSubtotalMinor,
                Money::percentage(
                    $productSubtotalMinor,
                    (int) round(
                        (float) ($configuration->advance_percentage
                            ?? $this->settings->get('preorder_default_advance_percentage', 0)) * 100
                    )
                )
            ),
            PreOrderPaymentRule::Full => $productSubtotalMinor,
        };
    }

    public function requiredDeliveryChargeMinor(PreOrderConfiguration $configuration): int
    {
        $value = $configuration->required_delivery_charge
            ?? $this->settings->get('preorder_default_delivery_charge', null);

        return $value === null || $value === '' ? 0 : Money::toMinor($value);
    }

    public function advanceAmountForProduct(Product $product, int $quantity = 1): int
    {
        $configuration = $product->preOrderConfiguration;
        if ($configuration === null) {
            return 0;
        }

        $unitPriceMinor = Money::toMinor($product->price);
        $lineSubtotalMinor = $unitPriceMinor * max(1, $quantity);

        return $this->productAdvanceMinor($configuration, $lineSubtotalMinor);
    }

    public function requiredDeliveryChargeForProduct(Product $product, int $quantity = 1): int
    {
        $configuration = $product->preOrderConfiguration;
        if ($configuration === null) {
            return 0;
        }

        return $this->requiredDeliveryChargeMinor($configuration);
    }

    /** @param array<string,mixed>|null $data */
    public function sync(Product $product, ?array $data): ?PreOrderConfiguration
    {
        if ($data === null || ! (bool) ($data['enabled'] ?? false)) {
            $existing = $product->preOrderConfiguration()->first();

            if ($existing !== null) {
                $existing->forceFill([
                    'status' => PreOrderStatus::Ended,
                    'version' => $existing->version + 1,
                ])->save();
            }

            return $existing;
        }

        $attributes = Arr::only($data, [
            'status',
            'starts_at',
            'ends_at',
            'expected_release_at',
            'maximum_quantity',
            'customer_purchase_limit',
            'payment_rule',
            'fixed_advance_amount',
            'advance_percentage',
            'required_delivery_charge',
            'allow_customer_cancellation',
            'cancellation_until',
            'cancellation_fee_percentage',
            'customer_message',
            'auto_convert_to_regular',
        ]);

        if (! array_key_exists('auto_convert_to_regular', $attributes)) {
            $attributes['auto_convert_to_regular'] = true;
        } else {
            $attributes['auto_convert_to_regular'] = (bool) $attributes['auto_convert_to_regular'];
        }

        foreach ([
            'starts_at', 'ends_at', 'expected_release_at', 'maximum_quantity',
            'customer_purchase_limit', 'fixed_advance_amount', 'advance_percentage',
            'required_delivery_charge', 'cancellation_until', 'customer_message',
        ] as $nullable) {
            if (($attributes[$nullable] ?? null) === '') {
                $attributes[$nullable] = null;
            }
        }

        $previous = $product->preOrderConfiguration()->first();

        if (
            $previous !== null
            && isset($attributes['maximum_quantity'])
            && $attributes['maximum_quantity'] !== null
            && (int) $attributes['maximum_quantity'] < (int) $previous->allocated_quantity
        ) {
            throw ValidationException::withMessages([
                'pre_order.maximum_quantity' => 'Maximum pre-order quantity cannot be lower than the quantity already allocated.',
            ]);
        }

        $previousStatus = $previous?->status;
        $previousRelease = $previous?->expected_release_at;

        $configuration = $product->preOrderConfiguration()->updateOrCreate(
            ['product_id' => $product->getKey()],
            $attributes,
        );

        $product->setRelation('preOrderConfiguration', $configuration);

        if ($previous !== null) {
            if ($previousStatus !== $configuration->status) {
                $this->notifyProductStatusAfterCommit(
                    (int) $product->getKey(),
                    $configuration->status
                );
            } elseif (
                $previousRelease !== null
                && $configuration->expected_release_at !== null
                && $configuration->expected_release_at->greaterThan($previousRelease)
            ) {
                $this->notifyProductStatusAfterCommit(
                    (int) $product->getKey(),
                    PreOrderStatus::Delayed
                );
            }
        }

        return $configuration;
    }

    public function notifyOrderStatusAfterCommit(Order $order, string $status): void
    {
        $orderId = (int) $order->getKey();

        DB::afterCommit(function () use ($orderId, $status): void {
            $fresh = Order::query()
                ->with(['customer:id,name,email', 'items.preOrderConfiguration'])
                ->find($orderId);

            if ($fresh === null) {
                return;
            }

            foreach ($fresh->items->where('line_type', 'preorder') as $item) {
                $notification = new PreOrderStatusNotification(
                    productName: $item->name,
                    status: $status,
                    expectedReleaseAt: $item->fulfillment_not_before,
                    orderNumber: $fresh->order_number,
                );

                if ($fresh->customer !== null) {
                    $fresh->customer->notify($notification);
                } elseif (filled($fresh->customer_email)) {
                    Notification::route('mail', $fresh->customer_email)->notify($notification);
                }
            }
        });
    }

    public function validateConfiguration(array $data): void
    {
        if (! (bool) ($data['enabled'] ?? false)) {
            return;
        }

        $status = PreOrderStatus::from((string) $data['status']);
        $rule = PreOrderPaymentRule::from((string) $data['payment_rule']);

        if ($status === PreOrderStatus::Scheduled && empty($data['starts_at'])) {
            throw ValidationException::withMessages([
                'pre_order.starts_at' => 'A scheduled pre-order requires a start date.',
            ]);
        }

        if ($rule === PreOrderPaymentRule::FixedAdvance) {
            $fixedAdvance = $data['fixed_advance_amount'] ?? null;
            $fixedAdvance = $fixedAdvance === null || $fixedAdvance === ''
                ? $this->settings->get('preorder_default_advance_fixed', '0.00')
                : $fixedAdvance;

            if ((float) $fixedAdvance <= 0) {
                throw ValidationException::withMessages([
                    'pre_order.fixed_advance_amount' => 'A fixed advance amount greater than zero is required locally or in global pre-order settings.',
                ]);
            }
        }

        if ($rule === PreOrderPaymentRule::Percentage) {
            $percentage = $data['advance_percentage'] ?? null;
            $percentage = $percentage === null || $percentage === ''
                ? $this->settings->get('preorder_default_advance_percentage', 0)
                : $percentage;
            $percentage = (float) $percentage;

            if ($percentage <= 0 || $percentage > 100) {
                throw ValidationException::withMessages([
                    'pre_order.advance_percentage' => 'Advance percentage must be greater than 0 and no more than 100, either locally or in global settings.',
                ]);
            }
        }

        $startsAt = $this->parseNullableDate($data['starts_at'] ?? null);
        $endsAt = $this->parseNullableDate($data['ends_at'] ?? null);
        $releaseAt = $this->parseNullableDate($data['expected_release_at'] ?? null);
        $cancellationUntil = $this->parseNullableDate($data['cancellation_until'] ?? null);

        if ($startsAt !== null && $endsAt !== null && $endsAt->lessThanOrEqualTo($startsAt)) {
            throw ValidationException::withMessages([
                'pre_order.ends_at' => 'Pre-order end date must be after the start date.',
            ]);
        }

        if ($startsAt !== null && $releaseAt !== null && $releaseAt->lessThan($startsAt)) {
            throw ValidationException::withMessages([
                'pre_order.expected_release_at' => 'Expected release date cannot be before the pre-order start date.',
            ]);
        }

        if ($releaseAt !== null && $cancellationUntil !== null && $cancellationUntil->greaterThan($releaseAt)) {
            throw ValidationException::withMessages([
                'pre_order.cancellation_until' => 'Cancellation deadline cannot be after the expected release date.',
            ]);
        }
    }

    private function notifyProductStatusAfterCommit(int $productId, PreOrderStatus $status): void
    {
        DB::afterCommit(function () use ($productId, $status): void {
            $product = Product::query()
                ->with('preOrderConfiguration')
                ->find($productId);

            if ($product !== null) {
                $this->notifyForStatus($product, $status);
            }
        });
    }

    private function notifyForStatus(Product $product, PreOrderStatus $status): void
    {
        if (! in_array($status, [
            PreOrderStatus::Active,
            PreOrderStatus::Delayed,
            PreOrderStatus::Ready,
            PreOrderStatus::Released,
            PreOrderStatus::Cancelled,
        ], true)) {
            return;
        }

        Order::query()
            ->whereHas('items', static fn ($query) => $query
                ->whereHas('preOrderConfiguration', static fn ($configurationQuery) => $configurationQuery
                    ->where('product_id', $product->getKey())))
            ->whereNotIn('status', ['cancelled', 'refunded'])
            ->with('customer:id,name,email')
            ->select(['id', 'customer_id', 'customer_name', 'customer_email', 'order_number'])
            ->orderBy('id')
            ->chunkById(200, function ($orders) use ($product, $status): void {
                foreach ($orders as $order) {
                    $notification = new PreOrderStatusNotification(
                        productName: $product->name,
                        status: $status,
                        expectedReleaseAt: $product->preOrderConfiguration?->expected_release_at,
                        orderNumber: $order->order_number,
                    );

                    if ($order->customer !== null) {
                        $order->customer->notify($notification);
                        continue;
                    }

                    if (filled($order->customer_email)) {
                        Notification::route('mail', $order->customer_email)->notify($notification);
                    }
                }
            });
    }
    private function normalizeNullableIdentity(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $value = trim($value);

        return $value === '' ? null : $value;
    }

    private function parseNullableDate(mixed $value): ?\Carbon\CarbonImmutable
    {
        if ($value === null || $value === '') {
            return null;
        }

        return \Carbon\CarbonImmutable::parse((string) $value);
    }

}

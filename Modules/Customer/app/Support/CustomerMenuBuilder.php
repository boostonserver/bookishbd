<?php

namespace Modules\Customer\Support;

use App\Models\Customer;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;
use Throwable;

final class CustomerMenuBuilder
{
    /**
     * @param array<int, array<string, mixed>|string> $items
     * @return array<int, array<string, mixed>|string>
     */
    public function build(array $items, Customer $customer): array
    {
        return array_values(array_filter(array_map(
            fn (array|string $item): array|string|null => is_array($item)
                ? $this->transform($item, $customer)
                : $item,
            $items,
        ), static fn (array|string|null $item): bool => $item !== null));
    }

    /** @param array<string, mixed> $item */
    private function transform(array $item, Customer $customer): ?array
    {
        $feature = $item['feature'] ?? null;

        if (is_string($feature) && ! config("customer.features.{$feature}", false)) {
            return null;
        }

        if (isset($item['route']) && is_string($item['route']) && ! Route::has($item['route'])) {
            return null;
        }

        if (isset($item['submenu']) && is_array($item['submenu'])) {
            $item['submenu'] = array_values(array_filter(array_map(
                fn (mixed $child): ?array => is_array($child)
                    ? $this->transform($child, $customer)
                    : null,
                $item['submenu'],
            )));

            if ($item['submenu'] === [] && ! isset($item['route'], $item['url'])) {
                return null;
            }
        }

        if (isset($item['badge']) && is_string($item['badge'])) {
            $label = $this->badge($item['badge'], $customer);

            if ($label !== null && $label !== '' && $label !== 0) {
                $item['label'] = $label;
                $item['label_color'] ??= 'info';
            }
        }

        unset($item['feature'], $item['badge']);

        return $item;
    }

    private function badge(string $badge, Customer $customer): string|int|null
    {
        $ttl = max(0, (int) config('customer.menu_counter_ttl_seconds', 30));
        $key = "customer-menu:{$customer->getKey()}:{$badge}";

        $resolver = function () use ($badge, $customer): string|int|null {
            try {
                return match ($badge) {
                    'orders' => $customer->orders()->count(),
                    'addresses' => $customer->addresses()->count(),
                    'wishlist' => $customer->wishlistProducts()->count(),
                    'reviews' => $customer->reviews()->count(),
                    // Implement from immutable wallet/points ledgers, not mutable columns.
                    'wallet', 'points' => null,
                    default => null,
                };
            } catch (Throwable $exception) {
                report($exception);

                return null;
            }
        };

        return $ttl === 0 ? $resolver() : Cache::remember($key, $ttl, $resolver);
    }
}

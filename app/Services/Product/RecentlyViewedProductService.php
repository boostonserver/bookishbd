<?php

declare(strict_types=1);

namespace App\Services\Product;

use App\Enums\ProductStatus;
use App\Models\Customer;
use App\Models\Product;
use App\Models\RecentProductView;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

final class RecentlyViewedProductService
{
    private const SESSION_KEY = 'storefront.recently_viewed_product_ids';

    /**
     * Track a successfully viewed storefront product.
     *
     * Guests are stored in the current session only. Authenticated customers are
     * persisted so their history survives browser/device changes.
     */
    public function record(Request $request, Product $product): void
    {
        if (! $this->isPublished($product)) {
            return;
        }

        $customer = $request->user('customer');

        if ($customer instanceof Customer) {
            $this->mergeGuestHistory($request, $customer);
            $this->persistCustomerView($customer, (int) $product->getKey());
            $this->pruneCustomerHistory($customer);

            return;
        }

        $this->recordGuestView($request, (int) $product->getKey());
    }

    /** @return Collection<int, Product> */
    public function homepage(Request $request, int $limit = 4): Collection
    {
        $limit = max(1, min($limit, 12));
        $customer = $request->user('customer');

        if ($customer instanceof Customer) {
            // This also performs a one-time guest -> customer merge after login.
            $this->mergeGuestHistory($request, $customer);

            return $this->customerProducts($customer, $limit);
        }

        return $this->guestProducts($request, $limit);
    }

    private function recordGuestView(Request $request, int $productId): void
    {
        if (! $request->hasSession()) {
            return;
        }

        $max = $this->sessionLimit();
        $ids = $this->guestIds($request)
            ->reject(static fn (int $id): bool => $id === $productId)
            ->prepend($productId)
            ->take($max)
            ->values()
            ->all();

        $request->session()->put(self::SESSION_KEY, $ids);
    }

    /** @return Collection<int, Product> */
    private function guestProducts(Request $request, int $limit): Collection
    {
        $ids = $this->guestIds($request)->take($limit)->values();

        if ($ids->isEmpty()) {
            return collect();
        }

        $products = Product::query()
            ->published()
            ->whereKey($ids->all())
            ->with($this->cardRelations())
            ->get()
            ->keyBy('id');

        // Preserve exact recency order stored in the session.
        return $ids
            ->map(static fn (int $id): ?Product => $products->get($id))
            ->filter()
            ->values();
    }

    /** @return Collection<int, Product> */
    private function customerProducts(Customer $customer, int $limit): Collection
    {
        return Product::query()
            ->published()
            ->select('products.*')
            ->join(
                'recent_product_views as recent_views',
                'recent_views.product_id',
                '=',
                'products.id'
            )
            ->where('recent_views.customer_id', $customer->getKey())
            ->with($this->cardRelations())
            ->orderByDesc('recent_views.last_viewed_at')
            ->orderByDesc('recent_views.id')
            ->limit($limit)
            ->get();
    }

    private function persistCustomerView(Customer $customer, int $productId): void
    {
        $now = now();

        RecentProductView::query()->upsert(
            [[
                'customer_id' => (int) $customer->getKey(),
                'product_id' => $productId,
                'last_viewed_at' => $now,
                'created_at' => $now,
                'updated_at' => $now,
            ]],
            ['customer_id', 'product_id'],
            ['last_viewed_at', 'updated_at']
        );
    }

    private function mergeGuestHistory(Request $request, Customer $customer): void
    {
        if (! $request->hasSession()) {
            return;
        }

        $ids = $this->guestIds($request);

        if ($ids->isEmpty()) {
            return;
        }

        // Do not persist stale/hidden products that may have changed since viewing.
        $validIds = Product::query()
            ->published()
            ->whereKey($ids->all())
            ->pluck('id')
            ->map(static fn (mixed $id): int => (int) $id)
            ->all();

        if ($validIds !== []) {
            $validSet = array_fill_keys($validIds, true);
            $now = now();
            $rows = [];

            foreach ($ids as $position => $productId) {
                if (! isset($validSet[$productId])) {
                    continue;
                }

                // Preserve guest order when rows are merged into persistent history.
                $viewedAt = $now->copy()->subSeconds($position + 1);

                $rows[] = [
                    'customer_id' => (int) $customer->getKey(),
                    'product_id' => $productId,
                    'last_viewed_at' => $viewedAt,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }

            if ($rows !== []) {
                RecentProductView::query()->upsert(
                    $rows,
                    ['customer_id', 'product_id'],
                    ['last_viewed_at', 'updated_at']
                );
            }
        }

        $request->session()->forget(self::SESSION_KEY);
        $this->pruneCustomerHistory($customer);
    }

    private function pruneCustomerHistory(Customer $customer): void
    {
        $keep = $this->customerHistoryLimit();

        $staleIds = RecentProductView::query()
            ->where('customer_id', $customer->getKey())
            ->orderByDesc('last_viewed_at')
            ->orderByDesc('id')
            ->offset($keep)
            ->limit(1000)
            ->pluck('id');

        if ($staleIds->isNotEmpty()) {
            RecentProductView::query()->whereKey($staleIds)->delete();
        }
    }

    /** @return Collection<int, int> */
    private function guestIds(Request $request): Collection
    {
        if (! $request->hasSession()) {
            return collect();
        }

        return collect($request->session()->get(self::SESSION_KEY, []))
            ->filter(static fn (mixed $id): bool => is_numeric($id) && (int) $id > 0)
            ->map(static fn (mixed $id): int => (int) $id)
            ->unique()
            ->values();
    }

    private function isPublished(Product $product): bool
    {
        return $product->status === ProductStatus::Active
            && $product->published_at !== null
            && $product->published_at->lessThanOrEqualTo(now());
    }

    /** @return array<int, string> */
    private function cardRelations(): array
    {
        return [
            'primaryImage:id,product_id,disk,path,alt_text,is_primary,sort_order',
            'categories:id,name,slug',
            'authors:id,name,name_bn,slug',
            'translators:id,name,name_bn,slug',
        ];
    }

    private function sessionLimit(): int
    {
        return max(
            4,
            min((int) config('catalog.storefront.recently_viewed.session_limit', 12), 30)
        );
    }

    private function customerHistoryLimit(): int
    {
        return max(
            20,
            min((int) config('catalog.storefront.recently_viewed.customer_history_limit', 100), 500)
        );
    }
}

<?php

namespace App\Services\Product;

use App\Enums\ProductStatus;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductMetric;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class BestsellerService
{
    /**
     * Cache duration in seconds (1 hour).
     */
    public const CACHE_TTL = 3600;

    /**
     * Maximum rank to qualify for a bestseller badge in a category.
     */
    public const MAX_RANK = 20;

    /**
     * In-memory request cache to prevent duplicate calculations in a single request.
     *
     * @var array<int, array<int, int>>
     */
    protected static array $categoryRanksCache = [];

    /**
     * Convert English digits to Bengali numerals.
     */
    public static function toBnNumber(int|string $number): string
    {
        $en = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
        $bn = ['০', '১', '২', '৩', '৪', '৫', '৬', '৭', '৮', '৯'];

        return str_replace($en, $bn, (string) $number);
    }

    /**
     * Get the top product IDs for a category mapped to their rank (1 to 20).
     *
     * @return array<int, int> Map of product_id => rank
     */
    public function getCategoryBestsellerRanks(int $categoryId, int $limit = self::MAX_RANK): array
    {
        if (isset(static::$categoryRanksCache[$categoryId])) {
            return static::$categoryRanksCache[$categoryId];
        }

        $cacheKey = "category_bestsellers_ranks_{$categoryId}_{$limit}";

        $ranks = Cache::remember($cacheKey, self::CACHE_TTL, function () use ($categoryId, $limit): array {
            $activeStatus = ProductStatus::Active->value ?? 'active';

            $productIds = DB::table('products')
                ->join('category_product', 'products.id', '=', 'category_product.product_id')
                ->leftJoin('product_metrics', 'products.id', '=', 'product_metrics.product_id')
                ->where('category_product.category_id', $categoryId)
                ->where('products.status', $activeStatus)
                ->whereNull('products.deleted_at')
                ->where('product_metrics.sold_quantity', '>', 0)
                ->orderByDesc('product_metrics.sold_quantity')
                ->orderByDesc('product_metrics.orders')
                ->orderByDesc('product_metrics.popularity_score')
                ->orderBy('products.id')
                ->limit($limit)
                ->select('products.id')
                ->pluck('id')
                ->all();

            $rankMap = [];
            foreach ($productIds as $index => $productId) {
                $rankMap[(int) $productId] = $index + 1;
            }

            return $rankMap;
        });

        static::$categoryRanksCache[$categoryId] = $ranks;

        return $ranks;
    }

    /**
     * Determine the bestseller badge info for a product.
     *
     * @return array{rank: int, rank_bn: string, category: Category, badge_text: string}|null
     */
    public function getProductBestsellerRank(Product $product, ?int $preferredCategoryId = null): ?array
    {
        if (! $product->relationLoaded('categories')) {
            $product->load(['categories' => function ($query) {
                $query->where('categories.is_active', true)
                    ->select(['categories.id', 'categories.parent_id', 'categories.name', 'categories.slug', 'categories.is_active']);
            }]);
        }

        $categories = $product->categories->filter(fn($c) => !isset($c->is_active) || (bool) $c->is_active);
        if ($categories->isEmpty()) {
            return null;
        }

        // If a specific preferred category was requested
        if ($preferredCategoryId !== null) {
            $preferred = $categories->firstWhere('id', $preferredCategoryId);
            if ($preferred) {
                $ranks = $this->getCategoryBestsellerRanks($preferred->id);
                if (isset($ranks[$product->id]) && $ranks[$product->id] <= self::MAX_RANK) {
                    $rank = $ranks[$product->id];
                    $rankBn = self::toBnNumber($rank);

                    return [
                        'rank' => $rank,
                        'rank_bn' => $rankBn,
                        'category' => $preferred,
                        'badge_text' => "#{$rankBn} বেস্টসেলার",
                    ];
                }
            }
        }

        // Find the best rank (minimum rank number 1..20) across all assigned categories
        $bestRank = null;
        $bestCategory = null;
        $genericSlugs = ['book', 'books', 'boi'];

        foreach ($categories as $category) {
            // Exclude root generic container categories if child categories exist
            if (empty($category->parent_id) && in_array(strtolower((string) $category->slug), $genericSlugs, true) && $categories->count() > 1) {
                continue;
            }

            $ranks = $this->getCategoryBestsellerRanks($category->id);
            if (isset($ranks[$product->id])) {
                $rank = $ranks[$product->id];
                if ($rank <= self::MAX_RANK) {
                    if ($bestRank === null || $rank < $bestRank) {
                        $bestRank = $rank;
                        $bestCategory = $category;
                    }
                }
            }
        }

        if ($bestRank === null || $bestCategory === null) {
            return null;
        }

        $rankBn = self::toBnNumber($bestRank);

        return [
            'rank' => $bestRank,
            'rank_bn' => $rankBn,
            'category' => $bestCategory,
            'badge_text' => "#{$rankBn} বেস্টসেলার",
        ];
    }

    /**
     * Record sales for a product when an order is confirmed/placed.
     */
    public function recordOrderSales(int $productId, int $quantity = 1): void
    {
        $metric = ProductMetric::firstOrCreate(
            ['product_id' => $productId],
            [
                'views' => 0,
                'cart_adds' => 0,
                'wishlist_adds' => 0,
                'orders' => 0,
                'sold_quantity' => 0,
                'rating_average' => 0,
                'rating_count' => 0,
                'popularity_score' => 0,
            ]
        );

        $metric->increment('sold_quantity', $quantity);
        $metric->increment('orders', 1);

        app(ProductPopularityService::class)->update($metric->refresh());

        $categoryIds = DB::table('category_product')
            ->where('product_id', $productId)
            ->pluck('category_id');

        foreach ($categoryIds as $catId) {
            $this->clearCategoryCache((int) $catId);
        }
    }

    /**
     * Clear category bestseller ranks cache.
     */
    public function clearCategoryCache(?int $categoryId = null): void
    {
        if ($categoryId !== null) {
            Cache::forget("category_bestsellers_ranks_{$categoryId}_" . self::MAX_RANK);
            unset(static::$categoryRanksCache[$categoryId]);
        } else {
            static::$categoryRanksCache = [];
            $categoryIds = DB::table('categories')->pluck('id');
            foreach ($categoryIds as $catId) {
                Cache::forget("category_bestsellers_ranks_{$catId}_" . self::MAX_RANK);
            }
        }
    }
}

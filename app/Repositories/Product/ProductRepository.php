<?php

declare(strict_types=1);

namespace App\Repositories\Product;

use App\Enums\ProductStatus;
use App\Exceptions\StaleProductVersionException;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Contracts\Pagination\CursorPaginator;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class ProductRepository implements ProductRepositoryInterface
{
    public function paginate(array $filters, int $perPage): CursorPaginator
    {
        $query = Product::query()
            ->select([
                'id',
                'name',
                'slug',
                'sku',
                'type',
                'status',
                'currency',
                'price',
                'track_inventory',
                'stock_quantity',
                'allow_backorder',
                'is_featured',
                'updated_at',
            ])
            ->withCount('categories')
            ->with([
                'primaryImage:id,product_id,disk,path,alt_text,is_primary,sort_order',
                'preOrderConfiguration',
            ]);

        $this->applyFilters($query, $filters);
        $this->applySorting($query, $filters['sort'] ?? 'newest');

        return $query->cursorPaginate($perPage)->withQueryString();
    }

    public function loadForEdit(Product $product): Product
    {
        return $product->load([
            'categories:id,name',
            'authors:id,name,name_bn',
            'translators:id,name,name_bn',
            'editors:id,name,name_bn',
            'publisher:id,name',
            'images:id,product_id,disk,path,original_name,alt_text,sort_order,is_primary',
            'preOrderConfiguration',
        ]);
    }

    public function create(array $attributes): Product
    {
        return Product::query()->create($attributes);
    }

    public function updateWithVersion(
        Product $product,
        array $attributes,
        int $expectedVersion
    ): Product {
        $affected = Product::query()
            ->whereKey($product->getKey())
            ->where('version', $expectedVersion)
            ->update([
                ...$attributes,
                'version' => $expectedVersion + 1,
            ]);

        if ($affected !== 1) {
            throw StaleProductVersionException::forProduct((int) $product->getKey());
        }

        return $product->refresh();
    }

    public function delete(Product $product): void
    {
        $product->deleteOrFail();
    }

    public function syncCategories(Product $product, array $categoryIds): void
    {
        $product->categories()->sync($categoryIds);
    }

    public function addImages(Product $product, array $images): void
    {
        if ($images === []) {
            return;
        }

        $existingPaths = $product->images()->pluck('path')->all();
        $filtered = array_values(array_filter(
            $images,
            fn(array $img): bool => !in_array($img['path'] ?? '', $existingPaths, true)
        ));

        if ($filtered !== []) {
            $product->images()->createMany($filtered);
        }
    }

    public function removeImages(Product $product, array $imageIds): void
    {
        if ($imageIds === []) {
            return;
        }

        ProductImage::query()
            ->where('product_id', $product->getKey())
            ->whereIn('id', $imageIds)
            ->delete();
    }

    public function storedPathsForImages(Product $product, array $imageIds): array
    {
        if ($imageIds === []) {
            return [];
        }

        return ProductImage::query()
            ->where('product_id', $product->getKey())
            ->whereIn('id', $imageIds)
            ->pluck('path')
            ->all();
    }

    public function setPrimaryImage(Product $product, ?int $imageId): void
    {
        ProductImage::query()
            ->where('product_id', $product->getKey())
            ->where('is_primary', true)
            ->update(['is_primary' => false]);

        if ($imageId === null) {
            return;
        }

        ProductImage::query()
            ->where('product_id', $product->getKey())
            ->whereKey($imageId)
            ->update(['is_primary' => true]);
    }

    public function ensurePrimaryImage(Product $product): void
    {
        $hasPrimary = ProductImage::query()
            ->where('product_id', $product->getKey())
            ->where('is_primary', true)
            ->exists();

        if ($hasPrimary) {
            return;
        }

        $firstImageId = ProductImage::query()
            ->where('product_id', $product->getKey())
            ->orderBy('sort_order')
            ->orderBy('id')
            ->value('id');

        if ($firstImageId !== null) {
            $this->setPrimaryImage($product, (int) $firstImageId);
        }
    }

    public function categoryOptions(): Collection
    {
        return Category::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name']);
    }

    public function slugExists(string $slug, ?int $ignoreProductId = null): bool
    {
        return Product::query()
            ->when(
                $ignoreProductId !== null,
                fn(Builder $query): Builder => $query->where('id', '!=', $ignoreProductId)
            )
            ->where('slug', $slug)
            ->exists();
    }

    private function applyFilters(Builder $query, array $filters): void
    {
        if ($search = trim((string) ($filters['search'] ?? ''))) {
            $prefix = addcslashes($search, '\\%_') . '%';

            $query->where(function (Builder $query) use ($search, $prefix): void {
                $query
                    ->where('sku', $search)
                    ->orWhere('slug', $search)
                    ->orWhere('name', 'like', $prefix);
            });
        }

        $query
            ->when(
                $filters['status'] ?? null,
                fn(Builder $query, string $status): Builder => $query->where('status', $status)
            )
            ->when(
                $filters['type'] ?? null,
                fn(Builder $query, string $type): Builder => $query->where('type', $type)
            )
            ->when(
                $filters['category_id'] ?? null,
                fn(Builder $categoryQuery, int|string $categoryId): Builder => $categoryQuery->whereHas(
                    'categories',
                    fn(Builder $q): Builder => $q->whereKey($categoryId)
                )
            )
            ->when(
                isset($filters['featured']) && $filters['featured'] !== '' && $filters['featured'] !== null,
                fn(Builder $query): Builder => $query->where('is_featured', (bool) $filters['featured'])
            )
            ->when(
                ($filters['pre_order'] ?? null) === 'active',
                fn(Builder $query): Builder => $query->whereHas(
                    'preOrderConfiguration',
                    fn(Builder $q): Builder => $q->where('status', '!=', \App\Enums\PreOrderStatus::Ended->value)
                )
            )
            ->when(
                ($filters['pre_order'] ?? null) === 'ended',
                fn(Builder $query): Builder => $query->whereHas(
                    'preOrderConfiguration',
                    fn(Builder $q): Builder => $q->where('status', \App\Enums\PreOrderStatus::Ended->value)
                )
            );

        match ($filters['stock'] ?? null) {
            'in_stock' => $query->where(function (Builder $query): void {
                    $query
                    ->where('track_inventory', false)
                    ->orWhere('stock_quantity', '>', 0)
                    ->orWhere('allow_backorder', true);
                }),
            'low_stock' => $query
                ->where('track_inventory', true)
                ->where('stock_quantity', '>', 0)
                ->whereColumn('stock_quantity', '<=', 'low_stock_threshold'),
            'out_of_stock' => $query
                ->where('track_inventory', true)
                ->where('stock_quantity', '<=', 0)
                ->where('allow_backorder', false),
            default => null,
        };
    }

    private function applySorting(Builder $query, string $sort): void
    {
        match ($sort) {
            'oldest' => $query->orderBy('id'),
            'name_asc' => $query->orderBy('name')->orderBy('id'),
            'name_desc' => $query->orderByDesc('name')->orderByDesc('id'),
            'price_asc' => $query->orderBy('price')->orderBy('id'),
            'price_desc' => $query->orderByDesc('price')->orderByDesc('id'),
            default => $query->orderByDesc('updated_at')->orderByDesc('id'),
        };
    }

    public function latestPublished(int $limit = 10): Collection
    {
        $ids = Cache::remember(
            "storefront:catalog:latest_product_ids:{$limit}",
            now()->addMinutes(15),
            static fn (): array => Product::query()
                ->published()
                ->orderByDesc('is_featured')
                ->latest('published_at')
                ->limit($limit)
                ->pluck('id')
                ->all()
        );

        if (empty($ids)) {
            return collect();
        }

        $products = Product::query()
            ->with([
                'primaryImage:id,product_id,disk,path,alt_text,is_primary,sort_order',
                'categories:id,name,slug',
                'authors:id,name,name_bn,slug',
                'translators:id,name,name_bn,slug',
                'editors:id,name,name_bn,slug',
                'preOrderConfiguration',
            ])
            ->whereIn('id', $ids)
            ->get()
            ->keyBy('id');

        return collect($ids)
            ->map(static fn (int $id): ?Product => $products->get($id))
            ->filter()
            ->values();
    }


    /**
     * @param  array<string, mixed>  $filters
     */
    public function paginatePublishedForStorefront(
        array $filters,
        int $perPage = 24
    ): LengthAwarePaginator {
        $query = Product::query()
            ->published()
            ->select([
                'id',
                'public_id',
                'name',
                'slug',
                'sku',
                'type',
                'status',
                'currency',
                'price',
                'compare_at_price',
                'publisher_id',
                'track_inventory',
                'stock_quantity',
                'allow_backorder',
                'is_featured',
                'rating_average',
                'rating_count',
                'published_at',
            ])
            ->with([
                'primaryImage:id,product_id,disk,path,alt_text,is_primary,sort_order',
                'categories' => static fn($query) => $query
                    ->select(['categories.id', 'categories.name', 'categories.slug'])
                    ->where('categories.is_active', true)
                    ->orderBy('categories.sort_order')
                    ->orderBy('categories.name'),
                'authors:id,name,name_bn,slug',
                'preOrderConfiguration',
            ]);

        $this->applyStorefrontFilters($query, $filters);
        $this->applyStorefrontSorting(
            $query,
            (string) ($filters['sort'] ?? 'newest')
        );

        return $query
            ->paginate(max(1, min($perPage, 48)))
            ->withQueryString();
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return array{min: float, max: float}
     */
    public function priceBoundsForPublishedStorefront(array $filters = []): array
    {
        $query = Product::query()->published();

        $this->applyStorefrontFilters(
            $query,
            $filters,
            includePrice: false
        );

        $bounds = $query
            ->selectRaw('MIN(products.price) as minimum_price, MAX(products.price) as maximum_price')
            ->first();

        return [
            'min' => (float) ($bounds?->minimum_price ?? 0),
            'max' => (float) ($bounds?->maximum_price ?? 0),
        ];
    }

    /** @return Collection<int, Category> */
    public function storefrontCategoryOptions(): Collection
    {
        return Category::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get([
                'id',
                'parent_id',
                'name',
                'slug',
                'sort_order',
            ]);
    }

    /**
     * @param  array<int, int>  $categoryIds
     * @param  array<string, mixed>  $filters
     */
    public function paginatePublishedForCategoryIds(
        array $categoryIds,
        array $filters,
        int $perPage
    ): LengthAwarePaginator {
        $query = $this->publishedCategoryQuery($categoryIds)
            ->select([
                'id',
                'public_id',
                'name',
                'slug',
                'sku',
                'type',
                'status',
                'currency',
                'price',
                'compare_at_price',
                'publisher_id',
                'track_inventory',
                'stock_quantity',
                'allow_backorder',
                'rating_average',
                'rating_count',
                'published_at',
            ])
            ->with([
                'primaryImage:id,product_id,disk,path,alt_text,is_primary,sort_order',
                'categories:id,name,slug',
                'preOrderConfiguration',
            ]);

        $this->applyStorefrontFilters($query, $filters);
        $this->applyStorefrontSorting($query, (string) ($filters['sort'] ?? 'newest'));

        return $query->paginate($perPage)->withQueryString();
    }

    /**
     * @param  array<int, int>  $categoryIds
     * @return array{min: float, max: float}
     */
    public function priceBoundsForCategoryIds(array $categoryIds): array
    {
        $bounds = $this->publishedCategoryQuery($categoryIds)
            ->selectRaw('MIN(price) as minimum_price, MAX(price) as maximum_price')
            ->first();

        return [
            'min' => (float) ($bounds?->minimum_price ?? 0),
            'max' => (float) ($bounds?->maximum_price ?? 0),
        ];
    }

    /**
     * @param  array<int, int>  $categoryIds
     */
    private function publishedCategoryQuery(array $categoryIds): Builder
    {
        return Product::query()
            ->published()
            ->whereHas(
                'categories',
                static fn(Builder $query): Builder => $query->whereIn(
                    'categories.id',
                    $categoryIds
                )
            );
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    private function applyStorefrontFilters(
        Builder $query,
        array $filters,
        bool $includePrice = true
    ): void {
        $search = trim((string) ($filters['search'] ?? ''));

        if ($search !== '') {
            $escaped = addcslashes($search, '\\%_');
            $prefix = $escaped . '%';

            $query->where(function (Builder $query) use ($search, $prefix): void {
                $query
                    ->where('sku', $search)
                    ->orWhere('slug', $search)
                    ->orWhere('sku', 'like', $prefix)
                    ->orWhere('name', 'like', $prefix);
            });
        }

        $categoryIds = collect($filters['category_ids'] ?? [])
            ->filter(static fn(mixed $id): bool => is_numeric($id))
            ->map(static fn(mixed $id): int => (int) $id)
            ->unique()
            ->values()
            ->all();

        if ($categoryIds !== []) {
            $query->whereHas(
                'categories',
                static fn(Builder $categoryQuery): Builder => $categoryQuery
                    ->where('categories.is_active', true)
                    ->whereIn('categories.id', $categoryIds)
            );
        }

        if ($includePrice) {
            $query
                ->when(
                    isset($filters['min_price']),
                    fn(Builder $query): Builder => $query->where(
                        'price',
                        '>=',
                        (float) $filters['min_price']
                    )
                )
                ->when(
                    isset($filters['max_price']),
                    fn(Builder $query): Builder => $query->where(
                        'price',
                        '<=',
                        (float) $filters['max_price']
                    )
                );
        }

        if (($filters['stock'] ?? null) === 'in_stock') {
            $query->where(function (Builder $query): void {
                $query
                    ->where('track_inventory', false)
                    ->orWhere('stock_quantity', '>', 0)
                    ->orWhere('allow_backorder', true);
            });
        }

        if (isset($filters['min_rating']) && is_numeric($filters['min_rating'])) {
            $query->where('rating_average', '>=', (float) $filters['min_rating']);
        }
    }

    private function applyStorefrontSorting(Builder $query, string $sort): void
    {
        match ($sort) {
            'price_asc' => $query->orderBy('price')->orderBy('id'),
            'price_desc' => $query->orderByDesc('price')->orderByDesc('id'),
            'name_asc' => $query->orderBy('name')->orderBy('id'),
            'rating_desc' => $query
                ->orderByDesc('rating_average')
                ->orderByDesc('rating_count')
                ->orderByDesc('id'),
            default => $query
                ->orderByDesc('is_featured')
                ->orderByDesc('published_at')
                ->orderByDesc('id'),
        };
    }

    public function findPublishedForStorefront(Product $product): Product
    {
        return Product::query()
            ->published()
            ->whereKey($product->getKey())
            ->with([
                'categories' => static fn($query) => $query
                    ->select(['categories.id', 'categories.parent_id', 'categories.name', 'categories.slug'])
                    ->where('categories.is_active', true)
                    ->with('parent:id,parent_id,name,slug')
                    ->orderBy('categories.sort_order')
                    ->orderBy('categories.name'),
                'primaryImage:id,product_id,disk,path,alt_text,is_primary,sort_order',
                'preOrderConfiguration',
                'authors:id,name,name_bn,slug,bio,bio_bn,photo',
                'translators:id,name,name_bn,slug,bio,bio_bn,photo',
                'editors:id,name,name_bn,slug,bio,bio_bn,photo',
                'publisher:id,name',
                'images' => static fn($query) => $query
                    ->select([
                        'id',
                        'product_id',
                        'disk',
                        'path',
                        'alt_text',
                        'is_primary',
                        'sort_order',
                    ])
                    ->orderByDesc('is_primary')
                    ->orderBy('sort_order')
                    ->orderBy('id'),
            ])
            ->firstOrFail();
    }

    public function relatedPublished(Product $product, int $limit = 8): Collection
    {
        $categoryIds = $product->categories
            ->pluck('id')
            ->map(static fn(mixed $id): int => (int) $id)
            ->all();

        if ($categoryIds === []) {
            return collect();
        }

        return Product::query()
            ->published()
            ->select([
                'id',
                'public_id',
                'name',
                'slug',
                'sku',
                'type',
                'status',
                'currency',
                'price',
                'compare_at_price',
                'publisher_id',
                'track_inventory',
                'stock_quantity',
                'allow_backorder',
                'is_featured',
                'rating_average',
                'rating_count',
                'published_at',
            ])
            ->where('id', '!=', $product->getKey())
            ->whereHas(
                'categories',
                static fn(Builder $query): Builder => $query->whereIn(
                    'categories.id',
                    $categoryIds
                )
            )
            ->with([
                'primaryImage:id,product_id,disk,path,alt_text,is_primary,sort_order',
                'categories' => static fn($query) => $query
                    ->select(['categories.id', 'categories.name', 'categories.slug'])
                    ->where('categories.is_active', true)
                    ->orderBy('categories.sort_order')
                    ->orderBy('categories.name'),
                'preOrderConfiguration',
            ])
            ->orderByDesc('is_featured')
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->limit(max(1, min($limit, 12)))
            ->get();
    }

    public function popularProducts(int $limit = 10): Collection
    {
        return Product::query()
            ->with([
                'images',
                'metrics',
                'preOrderConfiguration',
            ])
            ->where('status', ProductStatus::Active)
            ->whereHas('metrics')
            ->join(
                'product_metrics',
                'products.id',
                '=',
                'product_metrics.product_id'
            )
            ->orderByDesc('product_metrics.popularity_score')
            ->limit($limit)
            ->select('products.*')
            ->get();
    }

    public function categoryWiseBestSellers(int $limit = 3): Collection
    {
        $categoryIds = Cache::remember(
            "storefront:catalog:bestseller_category_ids:{$limit}",
            now()->addMinutes(30),
            static fn (): array => Category::query()
                ->whereHas('products.metrics')
                ->take(4)
                ->pluck('id')
                ->all()
        );

        if (empty($categoryIds)) {
            return collect();
        }

        return Category::query()
            ->with([
                'products' => function ($query) use ($limit) {
                    $query
                        ->whereHas('metrics')
                        ->with([
                            'primaryImage:id,product_id,disk,path,alt_text,is_primary,sort_order',
                            'metrics',
                            'preOrderConfiguration',
                        ])
                        ->join(
                            'product_metrics',
                            'products.id',
                            '=',
                            'product_metrics.product_id'
                        )
                        ->orderByDesc('product_metrics.popularity_score')
                        ->limit($limit)
                        ->select('products.*');
                },
            ])
            ->whereIn('id', $categoryIds)
            ->get();
    }
}

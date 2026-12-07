<?php

declare(strict_types=1);

namespace App\Repositories\Product;

use App\Models\Product;
use Illuminate\Contracts\Pagination\CursorPaginator;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface ProductRepositoryInterface
{
    public function paginate(array $filters, int $perPage): CursorPaginator;

    public function loadForEdit(Product $product): Product;

    public function create(array $attributes): Product;

    public function updateWithVersion(
        Product $product,
        array $attributes,
        int $expectedVersion
    ): Product;

    public function delete(Product $product): void;

    public function syncCategories(Product $product, array $categoryIds): void;

    public function addImages(Product $product, array $images): void;

    public function removeImages(Product $product, array $imageIds): void;

    public function storedPathsForImages(Product $product, array $imageIds): array;

    public function setPrimaryImage(Product $product, ?int $imageId): void;

    public function ensurePrimaryImage(Product $product): void;

    public function categoryOptions(): Collection;

    public function slugExists(string $slug, ?int $ignoreProductId = null): bool;

    public function latestPublished(int $limit = 10): Collection;

    /**
     * @param  array<string, mixed>  $filters
     */
    public function paginatePublishedForStorefront(
        array $filters,
        int $perPage = 24
    ): LengthAwarePaginator;

    /**
     * @param  array<string, mixed>  $filters
     * @return array{min: float, max: float}
     */
    public function priceBoundsForPublishedStorefront(array $filters = []): array;

    /** @return Collection<int, \App\Models\Category> */
    public function storefrontCategoryOptions(): Collection;

    /**
     * @param  array<int, int>  $categoryIds
     * @param  array<string, mixed>  $filters
     */
    public function paginatePublishedForCategoryIds(
        array $categoryIds,
        array $filters,
        int $perPage
    ): LengthAwarePaginator;

    /**
     * @param  array<int, int>  $categoryIds
     * @return array{min: float, max: float}
     */
    public function priceBoundsForCategoryIds(array $categoryIds): array;

    public function findPublishedForStorefront(Product $product): Product;

    /** @return Collection<int, Product> */
    public function relatedPublished(Product $product, int $limit = 8): Collection;

    /** @return Collection<int, Product> */
    public function popularProducts(int $limit = 10): Collection;

    public function categoryWiseBestSellers(int $limit = 3): Collection;
}

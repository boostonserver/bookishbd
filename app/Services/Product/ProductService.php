<?php

declare(strict_types=1);

namespace App\Services\Product;

use App\Enums\ProductStatus;
use App\Enums\ProductType;
use App\Exceptions\StaleProductVersionException;
use App\Models\Author;
use App\Models\Media;
use App\Models\Product;
use App\Models\Publisher;
use App\Models\Translator;
use App\Repositories\Product\ProductRepositoryInterface;
use App\Services\PreOrder\PreOrderService;
use App\Enums\PreOrderPaymentRule;
use App\Enums\PreOrderStatus;
use Illuminate\Contracts\Pagination\CursorPaginator;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Throwable;

class ProductService
{
    public function __construct(
        private readonly ProductRepositoryInterface $products,
        private readonly PreOrderService $preOrders,
    ) {
    }

    public function paginate(array $filters, int $perPage): CursorPaginator
    {
        return $this->products->paginate($filters, $perPage);
    }

    public function formOptions(): array
    {
        $authorOptions = Author::query()->where('is_active', true)->orderBy('name')->get(['id', 'name', 'name_bn']);

        return [
            'categoryOptions' => $this->products->categoryOptions(),
            'authorOptions' => $authorOptions,
            'translatorOptions' => $authorOptions,
            'editorOptions' => $authorOptions,
            'publisherOptions' => Publisher::query()->orderBy('name')->get(['id', 'name']),
            'statuses' => ProductStatus::cases(),
            'types' => ProductType::cases(),
            'defaultCurrency' => config('catalog.default_currency', 'BDT'),
            'preOrderStatuses' => PreOrderStatus::cases(),
            'preOrderPaymentRules' => PreOrderPaymentRule::cases(),
        ];
    }

    public function loadForEdit(Product $product): Product
    {
        return $this->products->loadForEdit($product);
    }

    public function create(array $data): Product
    {
        $categoryIds = $this->pullIntegerArray($data, 'category_ids');
        $authorIds = $this->pullIntegerArray($data, 'author_ids');
        $translatorIds = $this->pullIntegerArray($data, 'translator_ids');
        $editorIds = $this->pullIntegerArray($data, 'editor_ids');
        $preOrderData = Arr::pull($data, 'pre_order');

        $this->preOrders->validateConfiguration(is_array($preOrderData) ? $preOrderData : []);

        $samplePdf = Arr::pull($data, 'sample_pdf');
        if ($samplePdf instanceof UploadedFile) {
            $pdfFileName = 'sample_' . Str::random(24) . '.' . $samplePdf->getClientOriginalExtension();
            $data['sample_pdf'] = $samplePdf->storeAs('sample_pdfs', $pdfFileName, 'public');
        }

        $mediaPrimaryId = Arr::pull($data, 'media_primary_id');
        $mediaGalleryIds = $this->pullIntegerArray($data, 'media_gallery_ids');
        $primaryImage = Arr::pull($data, 'primary_image');
        $galleryImages = Arr::pull($data, 'gallery_images', []);
        $attributes = $this->normalizeAttributes($data);
        $newImages = $this->storeUploadedImages(
            $attributes['name'],
            $primaryImage,
            $galleryImages
        );

        $mediaImages = $this->resolveMediaLibraryImages(
            $attributes['name'],
            $primaryImage === null && $mediaPrimaryId ? (int) $mediaPrimaryId : null,
            $mediaGalleryIds,
            count($newImages)
        );

        $allNewImages = array_merge($newImages, $mediaImages);

        try {
            $product = DB::transaction(function () use ($attributes, $categoryIds, $authorIds, $translatorIds, $editorIds, $preOrderData, $allNewImages): Product {
                $product = $this->products->create($attributes);
                $this->products->syncCategories($product, $categoryIds);
                if (!empty($authorIds)) {
                    $product->authors()->sync($authorIds);
                }
                if (!empty($translatorIds)) {
                    $product->translators()->sync($translatorIds);
                }
                if (!empty($editorIds)) {
                    $product->editors()->sync($editorIds);
                }
                $this->products->addImages($product, $allNewImages);
                $this->products->ensurePrimaryImage($product);
                $this->preOrders->sync($product, is_array($preOrderData) ? $preOrderData : null);

                return $product;
            }, attempts: 3);
        } catch (Throwable $exception) {
            $this->deleteStoredImages($newImages);
            throw $exception;
        }

        $this->clearCache();

        $freshProduct = $this->products->loadForEdit($product->refresh());

        // Notify followers of author & publisher if product is active
        if ($freshProduct->status === ProductStatus::Active) {
            \App\Services\BookPublishNotificationService::notifyFollowers($freshProduct);
        }

        return $freshProduct;
    }

    public function update(Product $product, array $data): Product
    {
        $originalStatus = $product->status;
        $product = $this->products->loadForEdit($product);
        $categoryIds = $this->pullIntegerArray($data, 'category_ids');
        $authorIds = $this->pullIntegerArray($data, 'author_ids');
        $translatorIds = $this->pullIntegerArray($data, 'translator_ids');
        $editorIds = $this->pullIntegerArray($data, 'editor_ids');
        $preOrderData = Arr::pull($data, 'pre_order');
        $this->preOrders->validateConfiguration(is_array($preOrderData) ? $preOrderData : []);

        $samplePdf = Arr::pull($data, 'sample_pdf');
        $removeSamplePdf = (bool) Arr::pull($data, 'remove_sample_pdf', false);

        if ($removeSamplePdf && !empty($product->sample_pdf)) {
            Storage::disk('public')->delete($product->sample_pdf);
            $data['sample_pdf'] = null;
        } elseif ($samplePdf instanceof UploadedFile) {
            if (!empty($product->sample_pdf)) {
                Storage::disk('public')->delete($product->sample_pdf);
            }
            $pdfFileName = 'sample_' . Str::random(24) . '.' . $samplePdf->getClientOriginalExtension();
            $data['sample_pdf'] = $samplePdf->storeAs('sample_pdfs', $pdfFileName, 'public');
        } else {
            $data['sample_pdf'] = $product->sample_pdf;
        }

        $removeImageIds = $this->pullIntegerArray($data, 'remove_image_ids');
        $requestedPrimaryImageId = Arr::pull($data, 'primary_image_id');
        $expectedVersion = (int) Arr::pull($data, 'version');
        $primaryImage = Arr::pull($data, 'primary_image');
        $galleryImages = Arr::pull($data, 'gallery_images', []);
        $attributes = $this->normalizeAttributes($data, $product);
        $hasNewPrimaryImage = $primaryImage instanceof UploadedFile;
        $removedStoredImages = !empty($removeImageIds)
            ? $product->images()->whereIn('id', $removeImageIds)->pluck('path')->all()
            : [];
        $newImages = $this->storeUploadedImages(
            $attributes['name'],
            $primaryImage,
            $galleryImages
        );

        $mediaPrimaryId = Arr::pull($data, 'media_primary_id');
        $mediaGalleryIds = $this->pullIntegerArray($data, 'media_gallery_ids');
        $mediaImages = $this->resolveMediaLibraryImages(
            $attributes['name'],
            $primaryImage === null && $mediaPrimaryId ? (int) $mediaPrimaryId : null,
            $mediaGalleryIds,
            count($newImages)
        );

        $allNewImages = array_merge($newImages, $mediaImages);

        try {
            $updatedProduct = DB::transaction(function () use (
                $product,
                $attributes,
                $expectedVersion,
                $categoryIds,
                $authorIds,
                $translatorIds,
                $editorIds,
                $preOrderData,
                $removeImageIds,
                $requestedPrimaryImageId,
                $hasNewPrimaryImage,
                $allNewImages
            ): Product {
                $updatedProduct = $this->products->updateWithVersion(
                    $product,
                    $attributes,
                    $expectedVersion
                );

                $this->products->syncCategories($updatedProduct, $categoryIds);
                $updatedProduct->authors()->sync($authorIds);
                $updatedProduct->translators()->sync($translatorIds);
                $updatedProduct->editors()->sync($editorIds);
                $this->products->removeImages($updatedProduct, $removeImageIds);

                if ($hasNewPrimaryImage) {
                    $this->products->setPrimaryImage($updatedProduct, null);
                }

                $this->products->addImages($updatedProduct, $allNewImages);

                if (!$hasNewPrimaryImage && $requestedPrimaryImageId !== null) {
                    $this->products->setPrimaryImage(
                        $updatedProduct,
                        (int) $requestedPrimaryImageId
                    );
                }

                $this->products->ensurePrimaryImage($updatedProduct);
                $this->preOrders->sync(
                    $updatedProduct,
                    is_array($preOrderData) ? $preOrderData : null
                );

                return $updatedProduct;
            }, attempts: 3);
        } catch (StaleProductVersionException $exception) {
            $this->deleteStoredImages($newImages);

            throw ValidationException::withMessages([
                'product' => 'This product was changed by another administrator. Reload the edit page and apply your changes again.',
            ]);
        } catch (Throwable $exception) {
            $this->deleteStoredImages($newImages);
            throw $exception;
        }

        $this->deleteStoredImages($removedStoredImages);
        $this->clearCache();

        $freshUpdated = $this->products->loadForEdit($updatedProduct->refresh());

        // If newly activated or published, notify followers
        if ($originalStatus !== ProductStatus::Active && $freshUpdated->status === ProductStatus::Active) {
            \App\Services\BookPublishNotificationService::notifyFollowers($freshUpdated);
        }

        return $freshUpdated;
    }

    public function delete(Product $product): void
    {
        DB::transaction(
            fn() => $this->products->delete($product),
            attempts: 3
        );

        // Product assets are intentionally retained while the product is soft-deleted.
        $this->clearCache();
    }

    public function clearCache(): void
    {
        Cache::increment(config('catalog.cache_version_key', 'catalog:products:version'));
        Cache::forget('storefront:homepage:catalog:v4');
        Cache::forget('storefront:homepage:catalog:v5');
        Cache::increment('catalog:version');
        Cache::forget('storefront:catalog:latest_product_ids:10');
        Cache::forget('storefront:catalog:latest_product_ids:12');
    }

    private function normalizeAttributes(array $data, ?Product $product = null): array
    {
        $name = trim((string) $data['name']);
        $rawSku = trim((string) ($data['sku'] ?? ''));
        if ($rawSku === '') {
            $sku = $product?->sku ?? $this->uniqueSku();
        } else {
            $sku = $this->uniqueSku($rawSku, $product?->getKey());
        }
        $status = ProductStatus::from((string) $data['status']);
        $submittedSlug = trim((string) ($data['slug'] ?? ''));
        $slugBase = $submittedSlug !== '' ? Str::slug($submittedSlug) : Str::slug($name);

        $data['name'] = $name;
        $data['sku'] = $sku;
        $data['slug'] = $this->uniqueSlug($slugBase, $product?->getKey());
        $data['currency'] = Str::upper((string) ($data['currency'] ?? config('catalog.default_currency', 'BDT')));
        $data['published_at'] = $this->publishedAt($data, $status, $product);

        if (!(bool) $data['track_inventory']) {
            $data['stock_quantity'] = 0;
            $data['low_stock_threshold'] = 0;
            $data['allow_backorder'] = false;
        }

        return Arr::only($data, [
            'name',
            'slug',
            'sku',
            'type',
            'status',
            'currency',
            'price',
            'compare_at_price',
            'cost_price',
            'short_description',
            'description',
            'track_inventory',
            'stock_quantity',
            'low_stock_threshold',
            'allow_backorder',
            'weight_grams',
            'is_featured',
            'sort_order',
            'meta_title',
            'meta_description',
            'published_at',
            'publisher_id',
            'edition',
            'binding',
            'print_type',
            'isbn',
            'number_of_pages',
            'language',
            'country',
            'notice',
            'sample_pdf',
        ]);
    }

    private function publishedAt(
        array $data,
        ProductStatus $status,
        ?Product $product
    ): mixed {
        if ($status === ProductStatus::Draft) {
            return null;
        }

        if (!empty($data['published_at'])) {
            return $data['published_at'];
        }

        if ($status === ProductStatus::Active) {
            return $product?->published_at ?? now();
        }

        return $product?->published_at;
    }

    private function uniqueSlug(string $base, ?int $ignoreProductId = null): string
    {
        $base = $base !== '' ? $base : 'product';
        $slug = $base;
        $suffix = 2;

        while ($this->products->slugExists($slug, $ignoreProductId)) {
            $slug = $base . '-' . $suffix;
            $suffix++;
        }

        return $slug;
    }

    private function uniqueSku(?string $base = null, ?int $ignoreProductId = null): string
    {
        if (!empty($base)) {
            $candidate = Str::upper(trim($base));
            if (!Product::query()->where('sku', $candidate)->when($ignoreProductId, fn ($q) => $q->where('id', '!=', $ignoreProductId))->exists()) {
                return $candidate;
            }
        }

        do {
            $candidate = 'BK-' . Str::upper(Str::random(8));
        } while (Product::query()->where('sku', $candidate)->when($ignoreProductId, fn ($q) => $q->where('id', '!=', $ignoreProductId))->exists());

        return $candidate;
    }

    /**
     * @param  array<int, UploadedFile>  $galleryImages
     * @return array<int, array<string, mixed>>
     */
    private function storeUploadedImages(
        string $productName,
        ?UploadedFile $primaryImage,
        array $galleryImages
    ): array {
        $images = [];
        $sortOrder = 0;

        if ($primaryImage instanceof UploadedFile) {
            $images[] = $this->storeOneImage(
                $primaryImage,
                $productName,
                $sortOrder++,
                true
            );
        }

        foreach ($galleryImages as $galleryImage) {
            if (!$galleryImage instanceof UploadedFile) {
                continue;
            }

            $images[] = $this->storeOneImage(
                $galleryImage,
                $productName,
                $sortOrder++,
                false
            );
        }

        return $images;
    }

    private function storeOneImage(
        UploadedFile $image,
        string $altText,
        int $sortOrder,
        bool $isPrimary
    ): array {
        $disk = (string) config('catalog.media_disk', 'public');
        $directory = trim((string) config('catalog.media_directory', 'catalog/products'), '/');
        $directory .= '/' . now()->format('Y/m');

        $stored = app(\App\Services\Image\ImageOptimizationService::class)->optimizeAndStore(
            $image,
            $directory,
            $disk,
            1600,
            1600,
            85,
            'webp'
        );

        $path = $stored['path'];

        // Also track in Media Library for cross-system reuse
        try {
            Media::query()->firstOrCreate(
                ['path' => $path],
                [
                    'disk' => $disk,
                    'file_name' => $stored['file_name'],
                    'original_name' => $stored['original_name'],
                    'mime_type' => $stored['mime_type'],
                    'size_bytes' => $stored['size_bytes'],
                    'width' => $stored['width'],
                    'height' => $stored['height'],
                    'title' => $altText,
                    'alt_text' => $altText,
                ]
            );
        } catch (\Throwable $e) {
            // Non-blocking fallback
        }

        return [
            'disk' => $disk,
            'path' => $path,
            'original_name' => $stored['original_name'],
            'mime_type' => $stored['mime_type'],
            'size_bytes' => $stored['size_bytes'],
            'alt_text' => $altText,
            'sort_order' => $sortOrder,
            'is_primary' => $isPrimary,
        ];
    }

    /**
     * @param array<int, int> $galleryMediaIds
     * @return array<int, array<string, mixed>>
     */
    private function resolveMediaLibraryImages(
        string $productName,
        ?int $primaryMediaId,
        array $galleryMediaIds,
        int $startingSortOrder = 0
    ): array {
        $images = [];
        $sortOrder = $startingSortOrder;

        if ($primaryMediaId !== null) {
            $primaryMedia = Media::query()->find($primaryMediaId);
            if ($primaryMedia) {
                $images[] = [
                    'disk' => $primaryMedia->disk ?: 'public',
                    'path' => $primaryMedia->path,
                    'original_name' => $primaryMedia->original_name ?: $primaryMedia->file_name,
                    'mime_type' => $primaryMedia->mime_type,
                    'size_bytes' => $primaryMedia->size_bytes,
                    'alt_text' => $primaryMedia->alt_text ?: $productName,
                    'sort_order' => $sortOrder++,
                    'is_primary' => true,
                ];
            }
        }

        if (!empty($galleryMediaIds)) {
            $galleryMediaList = Media::query()->whereIn('id', $galleryMediaIds)->get();
            foreach ($galleryMediaList as $media) {
                $images[] = [
                    'disk' => $media->disk ?: 'public',
                    'path' => $media->path,
                    'original_name' => $media->original_name ?: $media->file_name,
                    'mime_type' => $media->mime_type,
                    'size_bytes' => $media->size_bytes,
                    'alt_text' => $media->alt_text ?: $productName,
                    'sort_order' => $sortOrder++,
                    'is_primary' => false,
                ];
            }
        }

        return $images;
    }

    /**
     * @param  array<int, array<string, mixed>>  $images
     */
    private function deleteStoredImages(array $images): void
    {
        foreach ($images as $image) {
            if (empty($image['disk']) || empty($image['path'])) {
                continue;
            }

            Storage::disk((string) $image['disk'])->delete((string) $image['path']);
        }
    }

    private function pullIntegerArray(array &$data, string $key): array
    {
        return collect(Arr::pull($data, $key, []))
            ->filter(fn(mixed $value): bool => is_numeric($value))
            ->map(fn(mixed $value): int => (int) $value)
            ->unique()
            ->values()
            ->all();
    }

    /**
     * @param  array<int, int>  $categoryIds
     * @param  array<string, mixed>  $filters
     */
    public function paginateCategoryProducts(
        array $categoryIds,
        array $filters,
        int $perPage = 24
    ): LengthAwarePaginator {
        return $this->products->paginatePublishedForCategoryIds(
            $categoryIds,
            $filters,
            $perPage
        );
    }

    /**
     * @param  array<int, int>  $categoryIds
     * @return array{min: float, max: float}
     */
    public function categoryPriceBounds(array $categoryIds): array
    {
        return $this->products->priceBoundsForCategoryIds($categoryIds);
    }

    public function latestProducts(int $limit = 10): Collection
    {
        return $this->products->latestPublished($limit);
    }

    public function popularProducts(int $limit = 10): Collection
    {
        return $this->products->popularProducts($limit);
    }

    public function categoryWiseBestSellers(int $limit = 3)
    {
        return $this->products
            ->categoryWiseBestSellers($limit);
    }


    /**
     * Build the public all-products catalog.
     *
     * Parent-category filters include all active descendants.
     *
     * @param  array<string, mixed>  $filters
     * @return array{
     *     products: LengthAwarePaginator,
     *     categories: array<int, array{id:int,name:string,slug:string,label:string,depth:int,category_ids:array<int,int>}>,
     *     selectedCategory: array<string, mixed>|null,
     *     filters: array<string, mixed>,
     *     priceBounds: array{min:float,max:float},
     *     perPage: int
     * }
     */
    public function storefrontAllProducts(array $filters = [], int $perPage = 24): array
    {
        $perPage = in_array($perPage, [12, 24, 36, 48], true)
            ? $perPage
            : 24;

        $categories = $this->buildStorefrontCategoryOptions(
            $this->products->storefrontCategoryOptions()
        );

        $selectedCategory = null;
        $selectedSlug = trim((string) ($filters['category'] ?? ''));

        if ($selectedSlug !== '') {
            $selectedCategory = collect($categories)
                ->firstWhere('slug', $selectedSlug);
        }

        $repositoryFilters = [
            'search' => filled($filters['search'] ?? null)
                ? trim((string) $filters['search'])
                : null,
            'category_ids' => $selectedCategory['category_ids'] ?? [],
            'min_price' => is_numeric($filters['min_price'] ?? null)
                ? (float) $filters['min_price']
                : null,
            'max_price' => is_numeric($filters['max_price'] ?? null)
                ? (float) $filters['max_price']
                : null,
            'stock' => ($filters['stock'] ?? null) === 'in_stock'
                ? 'in_stock'
                : null,
            'min_rating' => is_numeric($filters['min_rating'] ?? null)
                ? (float) $filters['min_rating']
                : null,
            'sort' => (string) ($filters['sort'] ?? 'newest'),
        ];

        $products = $this->products->paginatePublishedForStorefront(
            $repositoryFilters,
            $perPage
        );

        $priceFilters = $repositoryFilters;
        unset($priceFilters['min_price'], $priceFilters['max_price']);

        return [
            'products' => $products,
            'categories' => $categories,
            'selectedCategory' => $selectedCategory,
            'filters' => [
                'search' => $repositoryFilters['search'],
                'category' => $selectedCategory['slug'] ?? null,
                'min_price' => $repositoryFilters['min_price'],
                'max_price' => $repositoryFilters['max_price'],
                'stock' => $repositoryFilters['stock'],
                'sort' => $repositoryFilters['sort'],
            ],
            'priceBounds' => $this->products->priceBoundsForPublishedStorefront(
                $priceFilters
            ),
            'perPage' => $perPage,
        ];
    }

    /**
     * @return array{product: Product, relatedProducts: Collection<int, Product>}
     */
    public function storefrontDetails(Product $product, int $relatedLimit = 8): array
    {
        $product = $this->products->findPublishedForStorefront($product);

        return [
            'product' => $product,
            'relatedProducts' => $this->products->relatedPublished(
                $product,
                $relatedLimit
            ),
        ];
    }

    /**
     * @param  Collection<int, \App\Models\Category>  $categories
     * @return array<int, array{id:int,name:string,slug:string,label:string,depth:int,category_ids:array<int,int>}>
     */
    private function buildStorefrontCategoryOptions(Collection $categories): array
    {
        $byParent = $categories->groupBy(
            static fn($category): int => (int) ($category->parent_id ?? 0)
        );

        $options = [];

        $walk = function (int $parentId, int $depth) use (&$walk, &$options, $byParent): void {
            /** @var Collection<int, \App\Models\Category> $children */
            $children = $byParent->get($parentId, collect());

            foreach ($children as $category) {
                $categoryId = (int) $category->getKey();

                $options[] = [
                    'id' => $categoryId,
                    'name' => (string) $category->name,
                    'slug' => (string) $category->slug,
                    'label' => str_repeat('— ', $depth) . (string) $category->name,
                    'depth' => $depth,
                    'category_ids' => $this->collectStorefrontCategoryIds(
                        $categoryId,
                        $byParent
                    ),
                ];

                $walk($categoryId, $depth + 1);
            }
        };

        $walk(0, 0);

        return $options;
    }

    /**
     * @param  Collection<int, Collection<int, \App\Models\Category>>  $byParent
     * @return array<int, int>
     */
    private function collectStorefrontCategoryIds(
        int $categoryId,
        Collection $byParent
    ): array {
        $seen = [];
        $queue = [$categoryId];

        while ($queue !== []) {
            $currentId = array_shift($queue);

            if (isset($seen[$currentId])) {
                continue;
            }

            $seen[$currentId] = $currentId;

            foreach ($byParent->get($currentId, collect()) as $child) {
                $queue[] = (int) $child->getKey();
            }
        }

        return array_values($seen);
    }

}

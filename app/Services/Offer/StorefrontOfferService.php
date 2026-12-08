<?php

declare(strict_types=1);

namespace App\Services\Offer;

use App\DTO\Offer\StorefrontOfferData;
use App\Enums\OfferKind;
use App\Models\Author;
use App\Models\Category;
use App\Models\Offer;
use App\Models\Product;
use App\Models\Publisher;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

final class StorefrontOfferService
{
    public function __construct(
        private readonly OfferPricingService $pricing
    ) {}

    /** @return Collection<int, StorefrontOfferData> */
    public function homepage(int $limit = 4): Collection
    {
        $offers = $this->activeQuery()
            ->orderByDesc('is_featured')
            ->orderByDesc('priority')
            ->orderByRaw('CASE WHEN ends_at IS NULL THEN 1 ELSE 0 END')
            ->orderBy('ends_at')
            ->limit(max(1, min($limit * 2, 16)))
            ->get();

        return $offers
            ->map(fn (Offer $offer): StorefrontOfferData => $this->cardData($offer))
            ->filter(fn (StorefrontOfferData $data): bool => $this->isDisplayable($data))
            ->take($limit)
            ->values();
    }

    /** @return Collection<int, StorefrontOfferData> */
    public function featuredCombos(int $limit = 4): Collection
    {
        $offers = $this->activeQuery()
            ->where('kind', OfferKind::Combo->value)
            ->orderByDesc('is_featured')
            ->orderByDesc('priority')
            ->orderByRaw('CASE WHEN ends_at IS NULL THEN 1 ELSE 0 END')
            ->orderBy('ends_at')
            ->limit(max(1, min($limit * 2, 16)))
            ->get();

        return $offers
            ->map(fn (Offer $offer): StorefrontOfferData => $this->cardData($offer))
            ->filter(fn (StorefrontOfferData $data): bool => $this->isDisplayable($data))
            ->take($limit)
            ->values();
    }

    /** @return Collection<int, StorefrontOfferData> */
    public function featuredCampaigns(int $limit = 4): Collection
    {
        $offers = $this->activeQuery()
            ->whereIn('kind', [OfferKind::SpecialDiscount->value, OfferKind::Publisher->value])
            ->orderByDesc('is_featured')
            ->orderByDesc('priority')
            ->orderByRaw('CASE WHEN ends_at IS NULL THEN 1 ELSE 0 END')
            ->orderBy('ends_at')
            ->limit(max(1, min($limit * 2, 16)))
            ->get();

        return $offers
            ->map(fn (Offer $offer): StorefrontOfferData => $this->cardData($offer))
            ->filter(fn (StorefrontOfferData $data): bool => $this->isDisplayable($data))
            ->take($limit)
            ->values();
    }

    /** @return Collection<int, StorefrontOfferData> */
    public function forAuthor(int $authorId, int $limit = 6): Collection
    {
        $offers = $this->activeQuery()
            ->where('kind', OfferKind::Combo->value)
            ->whereHas('comboProducts', function (Builder $query) use ($authorId): void {
                $query->published()->where(function (Builder $sub) use ($authorId): void {
                    $sub->whereHas('authors', static fn (Builder $aq) => $aq->where('authors.id', $authorId))
                        ->orWhereHas('translators', static fn (Builder $tq) => $tq->where('authors.id', $authorId));
                });
            })
            ->orderByDesc('is_featured')
            ->orderByDesc('priority')
            ->orderByRaw('CASE WHEN ends_at IS NULL THEN 1 ELSE 0 END')
            ->orderBy('ends_at')
            ->limit(max(1, min($limit * 2, 16)))
            ->get();

        return $offers
            ->map(fn (Offer $offer): StorefrontOfferData => $this->cardData($offer))
            ->filter(fn (StorefrontOfferData $data): bool => $this->isDisplayable($data))
            ->take($limit)
            ->values();
    }

    /** @return Collection<int, StorefrontOfferData> */
    public function forPublisher(int $publisherId, int $limit = 6): Collection
    {
        $offers = $this->activeQuery()
            ->where('kind', OfferKind::Combo->value)
            ->where(function (Builder $query) use ($publisherId): void {
                $query->where('publisher_id', $publisherId)
                    ->orWhereHas('comboProducts', function (Builder $sub) use ($publisherId): void {
                        $sub->published()->where('publisher_id', $publisherId);
                    });
            })
            ->orderByDesc('is_featured')
            ->orderByDesc('priority')
            ->orderByRaw('CASE WHEN ends_at IS NULL THEN 1 ELSE 0 END')
            ->orderBy('ends_at')
            ->limit(max(1, min($limit * 2, 16)))
            ->get();

        return $offers
            ->map(fn (Offer $offer): StorefrontOfferData => $this->cardData($offer))
            ->filter(fn (StorefrontOfferData $data): bool => $this->isDisplayable($data))
            ->take($limit)
            ->values();
    }

    /** @return Collection<int, StorefrontOfferData> */
    public function forCategory(int $categoryId, int $limit = 6): Collection
    {
        $offers = $this->activeQuery()
            ->where('kind', OfferKind::Combo->value)
            ->where(function (Builder $query) use ($categoryId): void {
                $query->whereHas('categories', static fn (Builder $cq) => $cq->where('categories.id', $categoryId))
                    ->orWhereHas('comboProducts', function (Builder $sub) use ($categoryId): void {
                        $sub->published()->whereHas('categories', static fn (Builder $cq) => $cq->where('categories.id', $categoryId));
                    });
            })
            ->orderByDesc('is_featured')
            ->orderByDesc('priority')
            ->orderByRaw('CASE WHEN ends_at IS NULL THEN 1 ELSE 0 END')
            ->orderBy('ends_at')
            ->limit(max(1, min($limit * 2, 16)))
            ->get();

        return $offers
            ->map(fn (Offer $offer): StorefrontOfferData => $this->cardData($offer))
            ->filter(fn (StorefrontOfferData $data): bool => $this->isDisplayable($data))
            ->take($limit)
            ->values();
    }

    /** @return Collection<int, StorefrontOfferData> */
    public function forProduct(int $productId, int $limit = 4): Collection
    {
        $offers = $this->activeQuery()
            ->where('kind', OfferKind::Combo->value)
            ->whereHas('comboProducts', function (Builder $query) use ($productId): void {
                $query->where('products.id', $productId);
            })
            ->orderByDesc('is_featured')
            ->orderByDesc('priority')
            ->orderByRaw('CASE WHEN ends_at IS NULL THEN 1 ELSE 0 END')
            ->orderBy('ends_at')
            ->limit($limit)
            ->get();

        return $offers
            ->map(fn (Offer $offer): StorefrontOfferData => $this->cardData($offer))
            ->filter(fn (StorefrontOfferData $data): bool => $this->isDisplayable($data))
            ->take($limit)
            ->values();
    }

    /**
     * @return LengthAwarePaginator<StorefrontOfferData>
     */
    public function paginate(
        ?OfferKind $kind,
        int $perPage = 12
    ): LengthAwarePaginator {
        $paginator = $this->activeQuery()
            ->when(
                $kind !== null,
                fn (Builder $query): Builder => $query->where('kind', $kind->value)
            )
            ->orderByDesc('is_featured')
            ->orderByDesc('priority')
            ->orderByRaw('CASE WHEN ends_at IS NULL THEN 1 ELSE 0 END')
            ->orderBy('ends_at')
            ->orderByDesc('id')
            ->paginate($perPage)
            ->withQueryString();

        $paginator->setCollection(
            $paginator->getCollection()
                ->map(fn (Offer $offer): StorefrontOfferData => $this->cardData($offer))
                ->filter(fn (StorefrontOfferData $data): bool => $this->isDisplayable($data))
                ->values()
        );

        return $paginator;
    }

    /**
     * @param  array{
     *     search?: string,
     *     category?: string,
     *     author?: string,
     *     publisher?: string,
     *     min_price?: float|null,
     *     max_price?: float|null,
     *     stock?: string|null,
     *     sort?: string
     * }  $filters
     * @return array{
     *     offerData: StorefrontOfferData,
     *     products: LengthAwarePaginator<Product>|null,
     *     categories: Collection<int, Category>,
     *     authors: Collection<int, Author>,
     *     publishers: Collection<int, Publisher>,
     *     priceBounds: array{min: float, max: float},
     *     filters: array<string, mixed>
     * }
     */
    public function details(
        Offer $offer,
        int $perPage = 24,
        array $filters = []
    ): array {
        $this->ensureActive($offer);

        if ($offer->kind === OfferKind::Combo) {
            $data = $this->comboData($offer);

            return [
                'offerData' => $data,
                'products' => null,
                'categories' => collect(),
                'authors' => collect(),
                'publishers' => collect(),
                'priceBounds' => ['min' => 0.0, 'max' => 0.0],
                'filters' => [],
            ];
        }

        $offer->loadMissing(['products:id', 'categories:id', 'publisher']);
        $baseQuery = $this->eligibleProductQuery($offer);
        $totalEligibleCount = (clone $baseQuery)->count();

        if ($totalEligibleCount < 1) {
            $this->throwNotFound($offer);
        }

        $eligibleIdsSubquery = (clone $baseQuery)->reorder()->select('products.id');

        $priceBounds = [
            'min' => (float) ((clone $baseQuery)->min('price') ?? 0),
            'max' => (float) ((clone $baseQuery)->max('price') ?? 0),
        ];

        $categories = Category::query()
            ->where('is_active', true)
            ->whereIn('id', DB::table('category_product')->whereIn('product_id', $eligibleIdsSubquery)->select('category_id'))
            ->orderBy('name')
            ->get(['id', 'name', 'slug']);

        $authors = Author::query()
            ->where('is_active', true)
            ->whereIn('id', DB::table('author_product')->whereIn('product_id', $eligibleIdsSubquery)->select('author_id'))
            ->orderByRaw('COALESCE(name_bn, name)')
            ->get(['id', 'name', 'name_bn', 'slug']);

        $publishers = Publisher::query()
            ->where('is_active', true)
            ->whereIn('id', (clone $baseQuery)->reorder()->whereNotNull('publisher_id')->select('publisher_id'))
            ->orderBy('name')
            ->get(['id', 'name', 'slug']);

        $search = trim((string) ($filters['search'] ?? ''));
        $selectedCategory = trim((string) ($filters['category'] ?? ''));
        $selectedAuthor = trim((string) ($filters['author'] ?? ''));
        $selectedPublisher = trim((string) ($filters['publisher'] ?? ''));
        $minPrice = isset($filters['min_price']) && $filters['min_price'] !== null ? (float) $filters['min_price'] : null;
        $maxPrice = isset($filters['max_price']) && $filters['max_price'] !== null ? (float) $filters['max_price'] : null;
        $stock = $filters['stock'] ?? null;
        $sort = (string) ($filters['sort'] ?? 'best_selling');

        $filteredQuery = (clone $baseQuery)
            ->with(['authors:id,name,name_bn,slug', 'publisher:id,name,slug'])
            ->when($search !== '', function (Builder $q) use ($search): void {
                $escaped = addcslashes($search, '%_\\');
                $term = "%{$escaped}%";
                $q->where(function (Builder $sub) use ($term): void {
                    $sub->where('products.name', 'like', $term)
                        ->orWhere('products.slug', 'like', $term)
                        ->orWhereHas('authors', static function (Builder $aq) use ($term): void {
                            $aq->where('authors.name', 'like', $term)
                                ->orWhere('authors.name_bn', 'like', $term);
                        });
                });
            })
            ->when($selectedCategory !== '', function (Builder $q) use ($selectedCategory): void {
                $q->whereHas('categories', static fn (Builder $cq) => $cq->where('categories.slug', $selectedCategory));
            })
            ->when($selectedAuthor !== '', function (Builder $q) use ($selectedAuthor): void {
                $q->whereHas('authors', static fn (Builder $aq) => $aq->where('authors.slug', $selectedAuthor));
            })
            ->when($selectedPublisher !== '', function (Builder $q) use ($selectedPublisher): void {
                $q->whereHas('publisher', static fn (Builder $pq) => $pq->where('publishers.slug', $selectedPublisher));
            })
            ->when($minPrice !== null, static fn (Builder $q) => $q->where('products.price', '>=', $minPrice))
            ->when($maxPrice !== null, static fn (Builder $q) => $q->where('products.price', '<=', $maxPrice))
            ->when($stock === 'in_stock', static function (Builder $q): void {
                $q->where(function (Builder $sq): void {
                    $sq->where('products.track_inventory', false)
                        ->orWhere('products.stock_quantity', '>', 0)
                        ->orWhere('products.allow_backorder', true);
                });
            });

        $filteredQuery->reorder();
        match ($sort) {
            'newest' => $filteredQuery->orderByDesc('products.is_featured')
                ->orderByDesc('products.published_at')
                ->orderByDesc('products.id'),
            'price_asc' => $filteredQuery->orderBy('products.price')->orderBy('products.id'),
            'price_desc' => $filteredQuery->orderByDesc('products.price')->orderByDesc('products.id'),
            'name_asc' => $filteredQuery->orderBy('products.name')->orderBy('products.id'),
            'rating_desc' => $filteredQuery->orderByDesc('products.rating_average')
                ->orderByDesc('products.rating_count')
                ->orderByDesc('products.id'),
            default => $filteredQuery->leftJoin('product_metrics', 'products.id', '=', 'product_metrics.product_id')
                ->select('products.*')
                ->orderByRaw('COALESCE(product_metrics.sold_quantity, 0) DESC')
                ->orderByRaw('COALESCE(product_metrics.orders, 0) DESC')
                ->orderByRaw('COALESCE(product_metrics.popularity_score, 0) DESC')
                ->orderByDesc('products.is_featured')
                ->orderByDesc('products.published_at')
                ->orderByDesc('products.id'),
        };

        $products = $filteredQuery
            ->paginate(max(1, min($perPage, 48)))
            ->withQueryString();

        $productCollection = $products->getCollection();
        $quantity = max(1, (int) $offer->minimum_quantity);
        $quotes = $this->pricing->quoteProductsForOffer(
            $productCollection,
            $offer,
            $quantity
        );

        return [
            'offerData' => new StorefrontOfferData(
                offer: $offer,
                products: $productCollection,
                productQuotes: $quotes,
                comboQuote: null,
                eligibleProductCount: $totalEligibleCount,
            ),
            'products' => $products,
            'categories' => $categories,
            'authors' => $authors,
            'publishers' => $publishers,
            'priceBounds' => $priceBounds,
            'filters' => [
                'search' => $search,
                'category' => $selectedCategory,
                'author' => $selectedAuthor,
                'publisher' => $selectedPublisher,
                'min_price' => $minPrice,
                'max_price' => $maxPrice,
                'stock' => $stock,
                'sort' => $sort,
            ],
        ];
    }

    /**
     * Get active publisher offers.
     */
    public function publisherOffers(int $perPage = 12): LengthAwarePaginator
    {
        $paginator = Offer::query()
            ->activeAt()
            ->where('kind', OfferKind::Publisher->value)
            ->with('publisher')
            ->orderByDesc('is_featured')
            ->orderByDesc('priority')
            ->orderByRaw('CASE WHEN ends_at IS NULL THEN 1 ELSE 0 END')
            ->orderBy('ends_at')
            ->paginate($perPage)
            ->withQueryString();

        $paginator->setCollection(
            $paginator->getCollection()
                ->map(fn (Offer $offer): StorefrontOfferData => $this->publisherCardData($offer))
                ->filter(fn (StorefrontOfferData $data): bool => $data->eligibleProductCount > 0)
                ->values()
        );

        return $paginator;
    }

    /**
     * Get publisher offer details with category and price range filters.
     */
    public function publisherOfferDetails(Offer $offer, array $filters = [], int $perPage = 16): array
    {
        $this->ensureActive($offer);
        $offer->loadMissing('publisher');

        $query = $this->eligibleProductQuery($offer);

        // Filter by Category
        if (!empty($filters['category'])) {
            $query->whereHas('categories', function (Builder $q) use ($filters) {
                $q->where('slug', $filters['category'])->orWhere('categories.id', $filters['category']);
            });
        }

        // Filter by Price Range
        if (isset($filters['min_price']) && is_numeric($filters['min_price'])) {
            $query->where('price', '>=', (float) $filters['min_price']);
        }
        if (isset($filters['max_price']) && is_numeric($filters['max_price'])) {
            $query->where('price', '<=', (float) $filters['max_price']);
        }

        // Available categories for filter sidebar
        $availableCategories = \App\Models\Category::query()
            ->whereHas('products', function (Builder $q) use ($offer) {
                $q->where('publisher_id', $offer->publisher_id)
                    ->where('status', \App\Enums\ProductStatus::Active);
            })
            ->select(['id', 'name', 'slug'])
            ->orderBy('name')
            ->get();

        $products = $query->paginate($perPage)->withQueryString();

        $productCollection = $products->getCollection();
        $quotes = $this->pricing->quoteProductsForOffer(
            $productCollection,
            $offer,
            max(1, (int) $offer->minimum_quantity)
        );

        return [
            'offer' => $offer,
            'publisher' => $offer->publisher,
            'products' => $products,
            'productQuotes' => $quotes,
            'categories' => $availableCategories,
            'filters' => $filters,
            'totalEligible' => $products->total(),
        ];
    }

    private function activeQuery(): Builder
    {
        return Offer::query()
            ->activeAt()
            ->with([
                'products:id',
                'categories:id',
                'publisher:id,name,photo',
                'comboItems:id,offer_id,product_id,quantity,sort_order',
            ]);
    }

    private function cardData(Offer $offer): StorefrontOfferData
    {
        if ($offer->kind === OfferKind::Combo) {
            return $this->comboData($offer);
        }

        if ($offer->kind === OfferKind::Publisher) {
            return $this->publisherCardData($offer);
        }

        return $this->specialDiscountCardData($offer);
    }

    private function publisherCardData(Offer $offer): StorefrontOfferData
    {
        $offer->loadMissing('publisher');
        $query = $this->eligibleProductQuery($offer);
        $eligibleProductCount = (clone $query)->count();
        $products = $query->limit(4)->get();
        $quotes = $this->pricing->quoteProductsForOffer(
            $products,
            $offer,
            max(1, (int) $offer->minimum_quantity)
        );

        return new StorefrontOfferData(
            offer: $offer,
            products: $products,
            productQuotes: $quotes,
            comboQuote: null,
            eligibleProductCount: $eligibleProductCount,
        );
    }

    private function comboData(Offer $offer): StorefrontOfferData
    {
        $offer->loadMissing([
            'comboItems.product.primaryImage',
            'comboItems.product.categories:id,name,slug',
        ]);

        $products = $offer->comboItems
            ->map(fn ($item): ?Product => $item->product)
            ->filter()
            ->values();
        $sets = max(1, (int) $offer->minimum_quantity);

        return new StorefrontOfferData(
            offer: $offer,
            products: $products,
            productQuotes: collect(),
            comboQuote: $this->pricing->quoteComboOffer($offer, $sets, requireInStock: false),
            eligibleProductCount: $products->count(),
        );
    }

    private function specialDiscountCardData(Offer $offer): StorefrontOfferData
    {
        $offer->loadMissing(['products:id', 'categories:id']);
        $query = $this->eligibleProductQuery($offer);
        $eligibleProductCount = (clone $query)->count();
        $products = $query->limit(12)->get();
        $quotes = $this->pricing->quoteProductsForOffer(
            $products,
            $offer,
            max(1, (int) $offer->minimum_quantity)
        );

        return new StorefrontOfferData(
            offer: $offer,
            products: $products,
            productQuotes: $quotes,
            comboQuote: null,
            eligibleProductCount: $eligibleProductCount,
        );
    }

    private function eligibleProductQuery(Offer $offer): Builder
    {
        // 1. Publisher offer query
        if ($offer->kind === OfferKind::Publisher) {
            // Find all product IDs that are covered by active Special Discount offers
            $specialOfferProductIds = Offer::query()
                ->activeAt()
                ->where('kind', OfferKind::SpecialDiscount->value)
                ->with('products:id')
                ->get()
                ->pluck('products')
                ->flatten()
                ->pluck('id')
                ->all();

            return Product::query()
                ->published()
                ->where('currency', $offer->currency)
                ->where('publisher_id', $offer->publisher_id)
                ->where(function (Builder $q): void {
                    $q->where('track_inventory', false)
                        ->orWhere('stock_quantity', '>', 0)
                        ->orWhere('allow_backorder', true);
                })
                ->when(
                    !empty($specialOfferProductIds),
                    fn (Builder $q): Builder => $q->whereNotIn('products.id', $specialOfferProductIds)
                )
                ->when(
                    ! $offer->applies_to_sale_products,
                    static fn (Builder $query): Builder => $query->where(function (Builder $saleQuery): void {
                        $saleQuery
                            ->whereNull('compare_at_price')
                            ->orWhereColumn('compare_at_price', '<=', 'price');
                    })
                )
                ->with([
                    'primaryImage:id,product_id,disk,path,alt_text,is_primary,sort_order',
                    'categories' => static fn ($query) => $query
                        ->select(['categories.id', 'categories.name', 'categories.slug'])
                        ->where('categories.is_active', true)
                        ->orderBy('categories.sort_order')
                        ->orderBy('categories.name'),
                ])
                ->orderByDesc('is_featured')
                ->orderByDesc('published_at')
                ->orderByDesc('id');
        }

        // 2. Special Discount query
        $productIds = $offer->products
            ->pluck('id')
            ->map(static fn (mixed $id): int => (int) $id)
            ->all();
        $categoryIds = $offer->categories
            ->pluck('id')
            ->map(static fn (mixed $id): int => (int) $id)
            ->all();

        return Product::query()
            ->published()
            ->where('currency', $offer->currency)
            ->when(
                ! $offer->applies_to_sale_products,
                static fn (Builder $query): Builder => $query->where(function (Builder $saleQuery): void {
                    $saleQuery
                        ->whereNull('compare_at_price')
                        ->orWhereColumn('compare_at_price', '<=', 'price');
                })
            )
            ->where(function (Builder $query) use ($productIds, $categoryIds): void {
                if ($productIds !== []) {
                    $query->whereIn('products.id', $productIds);
                }

                if ($categoryIds !== []) {
                    $method = $productIds === [] ? 'whereHas' : 'orWhereHas';

                    $query->{$method}(
                        'categories',
                        static fn (Builder $categoryQuery): Builder => $categoryQuery
                            ->whereIn('categories.id', $categoryIds)
                    );
                }

                if ($productIds === [] && $categoryIds === []) {
                    $query->whereRaw('1 = 0');
                }
            })
            ->with([
                'primaryImage:id,product_id,disk,path,alt_text,is_primary,sort_order',
                'categories' => static fn ($query) => $query
                    ->select(['categories.id', 'categories.name', 'categories.slug'])
                    ->where('categories.is_active', true)
                    ->orderBy('categories.sort_order')
                    ->orderBy('categories.name'),
            ])
            ->orderByDesc('is_featured')
            ->orderByDesc('published_at')
            ->orderByDesc('id');
    }

    private function isDisplayable(StorefrontOfferData $data): bool
    {
        if ($data->isCombo()) {
            return $data->eligibleProductCount >= 2;
        }

        return $data->eligibleProductCount > 0;
    }

    private function ensureActive(Offer $offer): void
    {
        if (! $offer->isCurrentlyActive()) {
            $this->throwNotFound($offer);
        }
    }

    private function throwNotFound(Offer $offer): never
    {
        throw (new ModelNotFoundException())->setModel(
            Offer::class,
            [$offer->getRouteKey()]
        );
    }
}

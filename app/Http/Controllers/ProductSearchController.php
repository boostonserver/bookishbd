<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Author;
use App\Models\Category;
use App\Models\Product;
use App\Models\Publisher;
use App\Services\Offer\OfferPricingService;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

final class ProductSearchController extends Controller
{
    public function __invoke(Request $request): View|JsonResponse
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:120'],
        ]);

        $search = trim((string) ($validated['q'] ?? ''));

        $query = Product::query()
            ->published()
            ->with([
                'primaryImage:id,product_id,disk,path,alt_text,is_primary,sort_order',
                'categories:id,name,slug',
                'authors:id,name,name_bn,slug',
                'translators:id,name,name_bn,slug',
                'publisher:id,name',
                'preOrderConfiguration',
            ])
            ->when($search !== '', function (Builder $query) use ($search): void {
                $pattern = '%'.addcslashes($search, '\\%_').'%';

                $query->where(function (Builder $query) use ($pattern): void {
                    $query
                        ->where('name', 'like', $pattern)
                        ->orWhere('sku', 'like', $pattern)
                        ->orWhere('isbn', 'like', $pattern)
                        ->orWhereHas('authors', static function (Builder $authorQuery) use ($pattern): void {
                            $authorQuery
                                ->where('authors.name', 'like', $pattern)
                                ->orWhere('authors.name_bn', 'like', $pattern);
                        })
                        ->orWhereHas('translators', static function (Builder $translatorQuery) use ($pattern): void {
                            $translatorQuery
                                ->where('authors.name', 'like', $pattern)
                                ->orWhere('authors.name_bn', 'like', $pattern);
                        })
                        ->orWhereHas('publisher', static function (Builder $publisherQuery) use ($pattern): void {
                            $publisherQuery->where('publishers.name', 'like', $pattern);
                        })
                        ->orWhereHas('categories', static function (Builder $catQuery) use ($pattern): void {
                            $catQuery->where('categories.name', 'like', $pattern);
                        });
                });
            });

        // JSON Response for Real-Time AJAX Dropdown
        if ($request->expectsJson() || $request->ajax() || $request->query('format') === 'json') {
            if ($search === '') {
                return response()->json([
                    'data' => [],
                    'publishers' => [],
                    'authors' => [],
                    'total_count' => 0,
                    'query' => '',
                    'view_all_url' => route('search'),
                ]);
            }

            $totalCount = (clone $query)->count();

            $products = $query
                ->orderByDesc('is_featured')
                ->orderByDesc('published_at')
                ->orderByDesc('id')
                ->limit(8)
                ->get();

            // Fetch matching publishers for instant autocomplete
            $publishers = Publisher::query()
                ->where('is_active', true)
                ->search($search)
                ->withCount(['products' => static fn (Builder $q): Builder => $q->published()])
                ->limit(4)
                ->get()
                ->map(static fn (Publisher $pub): array => [
                    'id' => $pub->id,
                    'name' => $pub->name,
                    'photo_url' => $pub->photo_url,
                    'products_count' => (int) $pub->products_count,
                    'url' => route('publishers.show', $pub->id),
                ]);

            // Fetch matching authors for instant autocomplete
            $authorPattern = '%' . addcslashes($search, '\\%_') . '%';
            $authors = Author::query()
                ->where('is_active', true)
                ->where(function (Builder $q) use ($authorPattern): void {
                    $q->where('name', 'like', $authorPattern)
                        ->orWhere('name_bn', 'like', $authorPattern);
                })
                ->withCount(['products' => static fn (Builder $q): Builder => $q->published()])
                ->limit(4)
                ->get()
                ->map(static fn (Author $auth): array => [
                    'id' => $auth->id,
                    'name' => $auth->name_bn ?: $auth->name,
                    'photo_url' => $auth->photo_url,
                    'slug' => $auth->slug,
                    'products_count' => (int) $auth->products_count,
                    'url' => route('authors.show', $auth->slug ?? $auth->id),
                ]);

            $pricingService = app(OfferPricingService::class);

            $data = $products->map(function (Product $product) use ($pricingService): array {
                $quote = $pricingService->quoteProduct($product);
                $finalPrice = (float) $quote->finalUnitPrice();
                $originalPrice = (float) $quote->originalUnitPrice();
                $hasOfferDiscount = $quote->hasDiscount();
                $hasCatalogDiscount = $product->compare_at_price && (float) $product->compare_at_price > (float) $product->price;
                $hasDiscount = $hasOfferDiscount || $hasCatalogDiscount;

                $regularPrice = $hasOfferDiscount
                    ? $originalPrice
                    : (($hasCatalogDiscount && (float) $product->compare_at_price > 0) ? (float) $product->compare_at_price : $finalPrice);

                $discountPercent = 0;
                if ($hasDiscount && $regularPrice > $finalPrice && $regularPrice > 0) {
                    $discountPercent = (int) round((($regularPrice - $finalPrice) / $regularPrice) * 100);
                }

                $author = $product->authors->first();
                $translator = $product->translators->first();
                $authorText = '';
                if ($author && $translator) {
                    $authorText = ($author->name_bn ?: $author->name) . ' • অনু: ' . ($translator->name_bn ?: $translator->name);
                } elseif ($author) {
                    $authorText = $author->name_bn ?: $author->name;
                } elseif ($translator) {
                    $authorText = 'অনুবাদ: ' . ($translator->name_bn ?: $translator->name);
                } elseif ($product->publisher) {
                    $authorText = 'প্রকাশনী: ' . $product->publisher->name;
                }

                $primaryImage = $product->primaryImage;
                $imageUrl = $primaryImage?->url
                    ?? ($primaryImage?->path
                        ? Storage::disk($primaryImage->disk ?? config('catalog.media_disk', 'public'))->url($primaryImage->path)
                        : asset('images/fallback-book.webp'));

                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'slug' => $product->slug,
                    'url' => route('products.show', $product->slug),
                    'image_url' => $imageUrl,
                    'author' => $authorText,
                    'publisher' => $product->publisher?->name,
                    'price' => $finalPrice,
                    'price_formatted' => '৳ ' . number_format($finalPrice, 0),
                    'compare_price_formatted' => ($hasDiscount && $regularPrice > $finalPrice) ? ('৳ ' . number_format($regularPrice, 0)) : null,
                    'discount_percent' => $discountPercent,
                    'is_in_stock' => (bool) $product->is_in_stock,
                    'is_preorder' => (bool) $product->is_preorder,
                ];
            });

            return response()->json([
                'data' => $data,
                'publishers' => $publishers,
                'authors' => $authors,
                'total_count' => $totalCount,
                'query' => $search,
                'view_all_url' => route('search', ['q' => $search]),
            ]);
        }

        $selectedCategory = trim((string) $request->input('category', ''));
        $selectedAuthor = trim((string) $request->input('author', ''));
        $selectedPublisher = trim((string) $request->input('publisher', ''));
        $minPrice = $request->filled('min_price') && is_numeric($request->input('min_price')) ? (float) $request->input('min_price') : null;
        $maxPrice = $request->filled('max_price') && is_numeric($request->input('max_price')) ? (float) $request->input('max_price') : null;
        $stock = $request->input('stock');
        $minRating = $request->filled('min_rating') && is_numeric($request->input('min_rating')) ? (float) $request->input('min_rating') : null;
        $sort = (string) $request->input('sort', 'newest');
        $defaultPerPage = (int) (app(\App\Services\SettingService::class)->get('catalog_products_per_page') ?: 24);
        $perPage = (int) $request->input('per_page', $defaultPerPage);

        $baseSearchQuery = clone $query;

        // Price Bounds
        $priceBounds = [
            'min' => (float) ((clone $baseSearchQuery)->min('price') ?? 0),
            'max' => (float) ((clone $baseSearchQuery)->max('price') ?? 0),
        ];

        // Categories available in search results
        $categories = Category::query()
            ->where('is_active', true)
            ->whereHas('products', static function ($q) use ($search): void {
                $q->published();
                if ($search !== '') {
                    $pattern = '%' . addcslashes($search, '\\%_') . '%';
                    $q->where(function (Builder $query) use ($pattern): void {
                        $query->where('name', 'like', $pattern)
                            ->orWhere('sku', 'like', $pattern);
                    });
                }
            })
            ->orderBy('name')
            ->limit(30)
            ->get(['id', 'name', 'slug']);

        if ($categories->isEmpty()) {
            $categories = Category::query()
                ->where('is_active', true)
                ->whereNull('parent_id')
                ->orderBy('name')
                ->limit(20)
                ->get(['id', 'name', 'slug']);
        }

        // Apply filters to query
        $query
            ->when($selectedCategory !== '', function (Builder $q) use ($selectedCategory): void {
                $q->whereHas('categories', static fn ($catQuery) => $catQuery->where('categories.slug', $selectedCategory));
            })
            ->when($selectedAuthor !== '', function (Builder $q) use ($selectedAuthor): void {
                $q->whereHas('authors', static fn ($authorQuery) => $authorQuery->where('authors.slug', $selectedAuthor)->orWhere('authors.id', $selectedAuthor));
            })
            ->when($selectedPublisher !== '', function (Builder $q) use ($selectedPublisher): void {
                $q->where('publisher_id', $selectedPublisher);
            })
            ->when($minPrice !== null, function (Builder $q) use ($minPrice): void {
                $q->where('price', '>=', $minPrice);
            })
            ->when($maxPrice !== null, function (Builder $q) use ($maxPrice): void {
                $q->where('price', '<=', $maxPrice);
            })
            ->when($stock === 'in_stock', function (Builder $q): void {
                $q->where(function (Builder $stockQuery): void {
                    $stockQuery->where('track_inventory', false)
                        ->orWhere('stock_quantity', '>', 0)
                        ->orWhere('allow_backorder', true);
                });
            })
            ->when($minRating !== null, function (Builder $q) use ($minRating): void {
                $q->where('rating_average', '>=', $minRating);
            });

        // Sorting
        match ($sort) {
            'price_asc' => $query->orderBy('price')->orderBy('id'),
            'price_desc' => $query->orderByDesc('price')->orderByDesc('id'),
            'name_asc' => $query->orderBy('name')->orderBy('id'),
            'rating_desc' => $query->orderByDesc('rating_average')->orderByDesc('rating_count')->orderByDesc('id'),
            default => $query->orderByDesc('is_featured')
                ->orderByDesc('published_at')
                ->orderByDesc('id'),
        };

        $products = $query
            ->paginate(max(1, min($perPage, 48)))
            ->withQueryString();

        $filters = [
            'q' => $search,
            'category' => $selectedCategory,
            'author' => $selectedAuthor,
            'publisher' => $selectedPublisher,
            'min_price' => $minPrice,
            'max_price' => $maxPrice,
            'stock' => $stock,
            'min_rating' => $minRating,
            'sort' => $sort,
        ];

        $matchingPublishers = $search !== ''
            ? Publisher::query()
                ->where('is_active', true)
                ->search($search)
                ->withCount(['products' => static fn (Builder $q): Builder => $q->published()])
                ->limit(6)
                ->get()
            : collect();

        $searchPattern = '%' . addcslashes($search, '\\%_') . '%';
        $matchingAuthors = $search !== ''
            ? Author::query()
                ->where('is_active', true)
                ->where(function (Builder $q) use ($searchPattern): void {
                    $q->where('name', 'like', $searchPattern)
                        ->orWhere('name_bn', 'like', $searchPattern);
                })
                ->withCount(['products' => static fn (Builder $q): Builder => $q->published()])
                ->limit(6)
                ->get()
            : collect();

        return view('search.index', compact(
            'products',
            'search',
            'categories',
            'priceBounds',
            'filters',
            'matchingPublishers',
            'matchingAuthors'
        ));
    }
}

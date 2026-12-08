<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Author;
use App\Models\Category;
use App\Models\Publisher;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

final class PublisherController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('search', ''));
        $sort = (string) $request->input('sort', 'popular');

        $query = Publisher::query()
            ->withCount([
                'products as published_products_count' => static fn ($query) => $query->published(),
            ])
            ->when($search !== '', function ($query) use ($search): void {
                $term = '%' . addcslashes($search, '\\%_') . '%';
                $query->where(function ($q) use ($term): void {
                    $q->where('name', 'like', $term)
                        ->orWhere('email', 'like', $term);
                });
            });

        if ($sort === 'name_asc') {
            $query->orderBy('name');
        } else {
            $query->orderByDesc('published_products_count')
                ->orderBy('name');
        }

        $publishers = $query
            ->paginate(24)
            ->onEachSide(1)
            ->withQueryString();

        return view('publishers.index', compact('publishers', 'search', 'sort'));
    }

    public function show(string $idOrSlug, Request $request): View
    {
        $publisher = Publisher::where('id', $idOrSlug)
            ->orWhere('name', $idOrSlug)
            ->firstOrFail();

        $search = trim((string) $request->input('search', ''));
        $selectedAuthor = trim((string) $request->input('author', ''));
        $selectedCategory = trim((string) $request->input('category', ''));
        $minPrice = $request->filled('min_price') && is_numeric($request->input('min_price')) ? (float) $request->input('min_price') : null;
        $maxPrice = $request->filled('max_price') && is_numeric($request->input('max_price')) ? (float) $request->input('max_price') : null;
        $stock = $request->input('stock');
        $minRating = $request->filled('min_rating') && is_numeric($request->input('min_rating')) ? (float) $request->input('min_rating') : null;
        $sort = (string) $request->input('sort', 'best_selling');
        $defaultPerPage = (int) (app(\App\Services\SettingService::class)->get('catalog_products_per_page') ?: 24);
        $perPage = (int) $request->input('per_page', $defaultPerPage);

        $basePublisherQuery = $publisher->products()->published();

        // Price Bounds for this publisher's books
        $priceBounds = [
            'min' => (float) ((clone $basePublisherQuery)->min('price') ?? 0),
            'max' => (float) ((clone $basePublisherQuery)->max('price') ?? 0),
        ];

        // Authors who have books in this publisher
        $authors = Author::query()
            ->where('is_active', true)
            ->whereHas('products', static function ($q) use ($publisher): void {
                $q->published()->where('publisher_id', $publisher->id);
            })
            ->orderByRaw('COALESCE(name_bn, name)')
            ->get(['id', 'name', 'name_bn', 'slug']);

        // Categories of books in this publisher
        $categories = Category::query()
            ->where('is_active', true)
            ->whereHas('products', static function ($q) use ($publisher): void {
                $q->published()->where('publisher_id', $publisher->id);
            })
            ->orderBy('name')
            ->get(['id', 'name', 'slug']);

        // Filtered query
        $query = (clone $basePublisherQuery)
            ->with([
                'primaryImage:id,product_id,disk,path,alt_text,is_primary,sort_order',
                'categories:id,name,slug',
                'authors:id,name,name_bn,slug',
                'preOrderConfiguration',
            ])
            ->when($search !== '', function ($q) use ($search): void {
                $pattern = '%' . addcslashes($search, '\\%_') . '%';
                $q->where(function ($inner) use ($pattern): void {
                    $inner->where('name', 'like', $pattern)
                        ->orWhere('sku', 'like', $pattern);
                });
            })
            ->when($selectedAuthor !== '', function ($q) use ($selectedAuthor): void {
                $q->whereHas('authors', static fn ($authorQuery) => $authorQuery->where('authors.slug', $selectedAuthor)->orWhere('authors.id', $selectedAuthor));
            })
            ->when($selectedCategory !== '', function ($q) use ($selectedCategory): void {
                $q->whereHas('categories', static fn ($catQuery) => $catQuery->where('categories.slug', $selectedCategory));
            })
            ->when($minPrice !== null, function ($q) use ($minPrice): void {
                $q->where('price', '>=', $minPrice);
            })
            ->when($maxPrice !== null, function ($q) use ($maxPrice): void {
                $q->where('price', '<=', $maxPrice);
            })
            ->when($stock === 'in_stock', function ($q): void {
                $q->where(function ($stockQuery): void {
                    $stockQuery->where('track_inventory', false)
                        ->orWhere('stock_quantity', '>', 0)
                        ->orWhere('allow_backorder', true);
                });
            })
            ->when($minRating !== null, function ($q) use ($minRating): void {
                $q->where('products.rating_average', '>=', $minRating);
            });

        // Sorting
        match ($sort) {
            'newest' => $query->orderByDesc('products.is_featured')
                ->orderByDesc('products.published_at')
                ->orderByDesc('products.id'),
            'price_asc' => $query->orderBy('price')->orderBy('id'),
            'price_desc' => $query->orderByDesc('price')->orderByDesc('id'),
            'name_asc' => $query->orderBy('name')->orderBy('id'),
            'rating_desc' => $query->orderByDesc('products.rating_average')->orderByDesc('products.rating_count')->orderByDesc('products.id'),
            default => $query->leftJoin('product_metrics', 'products.id', '=', 'product_metrics.product_id')
                ->select('products.*')
                ->orderByRaw('COALESCE(product_metrics.sold_quantity, 0) DESC')
                ->orderByRaw('COALESCE(product_metrics.orders, 0) DESC')
                ->orderByRaw('COALESCE(product_metrics.popularity_score, 0) DESC')
                ->orderByDesc('products.is_featured')
                ->orderByDesc('products.published_at')
                ->orderByDesc('products.id'),
        };

        $products = $query->paginate(max(1, min($perPage, 48)))->withQueryString();

        $filters = [
            'search' => $search,
            'author' => $selectedAuthor,
            'category' => $selectedCategory,
            'min_price' => $minPrice,
            'max_price' => $maxPrice,
            'stock' => $stock,
            'min_rating' => $minRating,
            'sort' => $sort,
        ];

        $featuredCombos = app(\App\Services\Offer\StorefrontOfferService::class)->forPublisher((int) $publisher->id);

        return view('publishers.show', compact('publisher', 'products', 'authors', 'categories', 'priceBounds', 'filters', 'featuredCombos'));
    }
}
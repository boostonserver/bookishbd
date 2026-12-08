<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Author;
use App\Models\Category;
use App\Models\Product;
use App\Models\Publisher;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

final class AuthorController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('search', ''));
        $letter = trim((string) $request->input('letter', ''));
        $sort = (string) $request->input('sort', 'popular');
        $hasBooksOnly = $request->boolean('has_books', false);

        /*
         * The author directory lists all active authors/translators with their
         * total published books count (as author, translator, or editor).
         */
        $query = Author::query()
            ->where('is_active', true)
            ->withCount([
                'products as published_products_count' => static fn ($q) => $q->published(),
                'translatedProducts as published_translated_products_count' => static fn ($q) => $q->published(),
                'editedProducts as published_edited_products_count' => static fn ($q) => $q->published(),
            ])
            ->when($search !== '', function ($q) use ($search): void {
                $term = '%' . addcslashes($search, '\\%_') . '%';
                $q->where(static function ($sub) use ($term): void {
                    $sub->where('name', 'like', $term)
                        ->orWhere('name_bn', 'like', $term);
                });
            })
            ->when($letter !== '', function ($q) use ($letter): void {
                if ($letter === 'vowel') {
                    $vowels = ['অ', 'আ', 'ই', 'ঈ', 'উ', 'ঊ', 'ঋ', 'এ', 'ঐ', 'ও', 'ঔ'];
                    $q->where(static function ($sub) use ($vowels): void {
                        foreach ($vowels as $v) {
                            $sub->orWhere('name_bn', 'like', $v . '%')
                                ->orWhere('name', 'like', $v . '%');
                        }
                    });
                    return;
                }

                $prefix = addcslashes($letter, '\\%_') . '%';
                $q->where(static function ($sub) use ($prefix): void {
                    $sub->where('name_bn', 'like', $prefix)
                        ->orWhere('name', 'like', $prefix);
                });
            })
            ->when($hasBooksOnly, static function ($q): void {
                $q->where(static function ($sub): void {
                    $sub->whereHas('products', static fn ($p) => $p->published())
                        ->orWhereHas('translatedProducts', static fn ($p) => $p->published())
                        ->orWhereHas('editedProducts', static fn ($p) => $p->published());
                });
            });

        if ($sort === 'name_asc') {
            $query->orderByRaw("COALESCE(NULLIF(name_bn, ''), name) ASC");
        } else {
            $query->orderByRaw('(published_products_count + published_translated_products_count + published_edited_products_count) DESC')
                ->orderByRaw("COALESCE(NULLIF(name_bn, ''), name) ASC");
        }

        $authors = $query
            ->paginate(24)
            ->onEachSide(1)
            ->withQueryString();

        return view('authors.index', compact('authors', 'search', 'letter', 'sort', 'hasBooksOnly'));
    }

    public function show(Author $author, Request $request): View
    {
        abort_unless($author->is_active, 404);

        $search = trim((string) $request->input('search', ''));
        $selectedCategory = trim((string) $request->input('category', ''));
        $selectedPublisher = trim((string) $request->input('publisher', ''));
        $minPrice = $request->filled('min_price') && is_numeric($request->input('min_price')) ? (float) $request->input('min_price') : null;
        $maxPrice = $request->filled('max_price') && is_numeric($request->input('max_price')) ? (float) $request->input('max_price') : null;
        $stock = $request->input('stock');
        $minRating = $request->filled('min_rating') && is_numeric($request->input('min_rating')) ? (float) $request->input('min_rating') : null;
        $sort = (string) $request->input('sort', 'best_selling');
        $defaultPerPage = (int) (app(\App\Services\SettingService::class)->get('catalog_products_per_page') ?: 24);
        $perPage = (int) $request->input('per_page', $defaultPerPage);

        $baseAuthorQuery = Product::query()
            ->published()
            ->where(function ($query) use ($author): void {
                $query->whereHas('authors', static fn ($q) => $q->where('authors.id', $author->id))
                    ->orWhereHas('translators', static fn ($q) => $q->where('authors.id', $author->id))
                    ->orWhereHas('editors', static fn ($q) => $q->where('authors.id', $author->id));
            });

        // Price Bounds for this author's books
        $priceBounds = [
            'min' => (float) ((clone $baseAuthorQuery)->min('price') ?? 0),
            'max' => (float) ((clone $baseAuthorQuery)->max('price') ?? 0),
        ];

        // Categories available for this author's books
        $categories = Category::query()
            ->where('is_active', true)
            ->whereHas('products', function ($q) use ($author): void {
                $q->published()->where(function ($query) use ($author): void {
                    $query->whereHas('authors', static fn ($aq) => $aq->where('authors.id', $author->id))
                        ->orWhereHas('translators', static fn ($tq) => $tq->where('authors.id', $author->id))
                        ->orWhereHas('editors', static fn ($eq) => $eq->where('authors.id', $author->id));
                });
            })
            ->orderBy('name')
            ->get(['id', 'name', 'slug']);

        // Publishers available for this author's books
        $publishers = Publisher::query()
            ->whereHas('products', function ($q) use ($author): void {
                $q->published()->where(function ($query) use ($author): void {
                    $query->whereHas('authors', static fn ($aq) => $aq->where('authors.id', $author->id))
                        ->orWhereHas('translators', static fn ($tq) => $tq->where('authors.id', $author->id))
                        ->orWhereHas('editors', static fn ($eq) => $eq->where('authors.id', $author->id));
                });
            })
            ->orderBy('name')
            ->get(['id', 'name']);

        // Apply filters
        $query = (clone $baseAuthorQuery)
            ->with([
                'primaryImage:id,product_id,disk,path,alt_text,is_primary,sort_order',
                'categories:id,name,slug',
                'authors:id,name,name_bn,slug',
                'translators:id,name,name_bn,slug',
                'editors:id,name,name_bn,slug',
                'preOrderConfiguration',
            ])
            ->when($search !== '', function ($q) use ($search): void {
                $pattern = '%' . addcslashes($search, '\\%_') . '%';
                $q->where(function ($inner) use ($pattern): void {
                    $inner->where('name', 'like', $pattern)
                        ->orWhere('sku', 'like', $pattern);
                });
            })
            ->when($selectedCategory !== '', function ($q) use ($selectedCategory): void {
                $q->whereHas('categories', static fn ($catQuery) => $catQuery->where('categories.slug', $selectedCategory));
            })
            ->when($selectedPublisher !== '', function ($q) use ($selectedPublisher): void {
                $q->where('publisher_id', $selectedPublisher);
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
            'category' => $selectedCategory,
            'publisher' => $selectedPublisher,
            'min_price' => $minPrice,
            'max_price' => $maxPrice,
            'stock' => $stock,
            'min_rating' => $minRating,
            'sort' => $sort,
        ];

        $featuredCombos = app(\App\Services\Offer\StorefrontOfferService::class)->forAuthor((int) $author->id);

        return view('authors.show', compact('author', 'products', 'categories', 'publishers', 'priceBounds', 'filters', 'featuredCombos'));
    }
}

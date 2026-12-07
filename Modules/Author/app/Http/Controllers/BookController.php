<?php

declare(strict_types=1);

namespace Modules\Author\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class BookController extends Controller
{
    public function index(Request $request): View
    {
        $author = Auth::guard('author')->user();
        $authorId = (int) $author->id;

        $role = $request->input('role', 'all');

        $authoredProductIds = DB::table('author_book')->where('author_id', $authorId)->pluck('product_id')->toArray();
        $translatedProductIds = DB::table('translator_book')->where('translator_id', $authorId)->pluck('product_id')->toArray();

        $selectedIds = match ($role) {
            'authored' => $authoredProductIds,
            'translated' => $translatedProductIds,
            default => array_unique(array_merge($authoredProductIds, $translatedProductIds)),
        };

        $query = Product::whereIn('id', $selectedIds)
            ->with(['primaryImage', 'publisher', 'categories'])
            ->withCount(['orderItems as units_sold' => static function ($q) {
                $q->select(DB::raw('COALESCE(SUM(quantity), 0)'));
            }]);

        // Search
        if ($search = $request->input('search')) {
            $term = '%' . addcslashes(trim($search), '\\%_') . '%';
            $query->where(function ($q) use ($term) {
                $q->where('name', 'like', $term)
                  ->orWhere('name_bn', 'like', $term)
                  ->orWhere('sku', 'like', $term);
            });
        }

        // Category Filter
        if ($categoryId = $request->input('category_id')) {
            $query->whereHas('categories', function ($q) use ($categoryId) {
                $q->where('categories.id', (int) $categoryId);
            });
        }

        // Sorting
        $sort = $request->input('sort', 'latest');
        match ($sort) {
            'best_selling' => $query->orderByDesc('units_sold'),
            'stock_low' => $query->orderBy('stock_quantity', 'asc'),
            'stock_high' => $query->orderByDesc('stock_quantity'),
            default => $query->latest('id'),
        };

        $books = $query->paginate(15)->withQueryString();
        $categories = Category::query()->where('is_active', true)->orderBy('name')->get(['id', 'name']);

        return view('author::books.index', compact(
            'books',
            'categories',
            'role',
            'sort',
            'authoredProductIds',
            'translatedProductIds'
        ));
    }
}

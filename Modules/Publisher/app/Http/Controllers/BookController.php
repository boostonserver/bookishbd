<?php

declare(strict_types=1);

namespace Modules\Publisher\Http\Controllers;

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
        $publisher = Auth::guard('publisher')->user();
        $publisherId = (int) $publisher->id;

        $query = Product::where('publisher_id', $publisherId)
            ->with(['primaryImage', 'categories', 'authors'])
            ->withCount(['orderItems as units_sold' => static function ($q) {
                $q->select(DB::raw('COALESCE(SUM(quantity), 0)'));
            }]);

        // Search
        if ($search = $request->input('search')) {
            $term = '%' . addcslashes(trim($search), '\%_') . '%';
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

        // Stock Status Filter
        $stockStatus = $request->input('stock_status', 'all');
        if ($stockStatus === 'in_stock') {
            $query->where('stock_quantity', '>', 5);
        } elseif ($stockStatus === 'low_stock') {
            $query->where('stock_quantity', '<=', 5)->where('stock_quantity', '>', 0);
        } elseif ($stockStatus === 'out_of_stock') {
            $query->where('stock_quantity', '<=', 0);
        }

        // Sorting
        $sort = $request->input('sort', 'latest');
        match ($sort) {
            'best_selling' => $query->orderByDesc('units_sold'),
            'stock_low' => $query->orderBy('stock_quantity', 'asc'),
            'stock_high' => $query->orderByDesc('stock_quantity'),
            'price_high' => $query->orderByDesc('price'),
            'price_low' => $query->orderBy('price', 'asc'),
            default => $query->latest('id'),
        };

        $books = $query->paginate(15)->withQueryString();
        $categories = Category::query()->where('is_active', true)->orderBy('name')->get(['id', 'name']);

        return view('publisher::books.index', compact('books', 'categories', 'stockStatus', 'sort'));
    }
}

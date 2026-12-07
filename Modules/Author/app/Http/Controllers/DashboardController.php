<?php

declare(strict_types=1);

namespace Modules\Author\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductReview;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $author = Auth::guard('author')->user();
        if (!$author) {
            return redirect()->route('author.login');
        }

        $authorId = (int) $author->id;

        // Written books and translated books
        $authoredProductIds = DB::table('author_book')->where('author_id', $authorId)->pluck('product_id')->toArray();
        $translatedProductIds = DB::table('translator_book')->where('translator_id', $authorId)->pluck('product_id')->toArray();
        $allProductIds = array_unique(array_merge($authoredProductIds, $translatedProductIds));

        $totalBooks = count($allProductIds);
        $totalFollowers = $author->followers()->count();

        // Total Copies Sold (Only count of pieces sold - NO MONEY / REVENUE!)
        $totalUnitsSold = 0;
        if (!empty($allProductIds)) {
            $totalUnitsSold = (int) OrderItem::whereIn('product_id', $allProductIds)->sum('quantity');
        }

        // Top Selling Books of this author
        $topSellingBooks = collect();
        if (!empty($allProductIds)) {
            $topSellingBooks = Product::whereIn('id', $allProductIds)
                ->with(['primaryImage', 'publisher', 'categories'])
                ->withCount(['orderItems as units_sold' => static function ($q) {
                    $q->select(DB::raw('COALESCE(SUM(quantity), 0)'));
                }])
                ->orderByDesc('units_sold')
                ->limit(5)
                ->get();
        }

        // Recent Reviews on Author's books
        $recentReviews = collect();
        if (!empty($allProductIds) && class_exists(ProductReview::class)) {
            $recentReviews = ProductReview::whereIn('product_id', $allProductIds)
                ->with(['customer', 'product'])
                ->latest()
                ->limit(5)
                ->get();
        }

        return view('author::dashboard', compact(
            'author',
            'totalBooks',
            'totalUnitsSold',
            'totalFollowers',
            'topSellingBooks',
            'recentReviews'
        ));
    }
}

<?php

namespace Modules\Publisher\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\SupportTicket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $publisher = Auth::guard('publisher')->user();
        if (!$publisher) {
            return redirect()->route('publisher.login');
        }

        $publisherId = (int) $publisher->id;

        // 1. Core Summary Stats
        $totalBooks = Product::where('publisher_id', $publisherId)->count();
        $publishedBooks = Product::where('publisher_id', $publisherId)->published()->count();
        $totalStock = (int) Product::where('publisher_id', $publisherId)->sum('stock_quantity');
        $lowStockBooks = Product::where('publisher_id', $publisherId)
            ->where('stock_quantity', '<=', 5)
            ->where('stock_quantity', '>', 0)
            ->count();
        $outOfStockBooks = Product::where('publisher_id', $publisherId)
            ->where('stock_quantity', '<=', 0)
            ->count();

        // 2. Sales & Revenue
        $publisherProductIds = Product::where('publisher_id', $publisherId)->pluck('id');

        $totalUnitsSold = 0;
        $totalRevenue = 0.0;

        if ($publisherProductIds->isNotEmpty()) {
            $salesStats = OrderItem::whereIn('product_id', $publisherProductIds)
                ->selectRaw('COALESCE(SUM(quantity), 0) as total_units, COALESCE(SUM(line_total), 0) as total_rev')
                ->first();

            $totalUnitsSold = (int) ($salesStats->total_units ?? 0);
            $totalRevenue = (float) ($salesStats->total_rev ?? 0.0);
        }

        // 3. Top Selling Books
        $topSellingBooks = Product::where('publisher_id', $publisherId)
            ->with(['primaryImage', 'categories'])
            ->withCount(['orderItems as units_sold' => static function ($q) {
                $q->select(DB::raw('COALESCE(SUM(quantity), 0)'));
            }])
            ->orderByDesc('units_sold')
            ->limit(5)
            ->get();

        // 4. Low Stock Alert Books
        $lowStockList = Product::where('publisher_id', $publisherId)
            ->where('stock_quantity', '<=', 5)
            ->with('primaryImage')
            ->orderBy('stock_quantity', 'asc')
            ->limit(5)
            ->get();

        // 5. Recent Support Tickets
        $recentTickets = SupportTicket::forPublisher($publisherId)
            ->with('messages')
            ->latest('updated_at')
            ->limit(5)
            ->get();

        $openTicketsCount = SupportTicket::forPublisher($publisherId)->open()->count();

        return view('publisher::dashboard', compact(
            'publisher',
            'totalBooks',
            'publishedBooks',
            'totalStock',
            'lowStockBooks',
            'outOfStockBooks',
            'totalUnitsSold',
            'totalRevenue',
            'topSellingBooks',
            'lowStockList',
            'recentTickets',
            'openTicketsCount'
        ));
    }
}

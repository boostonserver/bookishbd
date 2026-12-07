<?php

declare(strict_types=1);

namespace Modules\Admin\Http\Controllers;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Models\Author;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use App\Models\Publisher;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

final class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $today = Carbon::today();
        $startOfMonth = Carbon::now()->startOfMonth();

        // 1. Financial & Order Totals
        $totalSales = (float) Order::query()
            ->where('status', '!=', OrderStatus::Cancelled->value)
            ->sum('grand_total');

        $todaySales = (float) Order::query()
            ->where('status', '!=', OrderStatus::Cancelled->value)
            ->whereDate('created_at', $today)
            ->sum('grand_total');

        $monthSales = (float) Order::query()
            ->where('status', '!=', OrderStatus::Cancelled->value)
            ->where('created_at', '>=', $startOfMonth)
            ->sum('grand_total');

        $totalOrders = Order::query()->count();
        $pendingOrders = Order::query()->where('status', OrderStatus::Pending->value)->count();
        $confirmedOrders = Order::query()->where('status', OrderStatus::Confirmed->value)->count();
        $processingOrders = Order::query()->where('status', OrderStatus::Processing->value)->count();
        $shippedOrders = Order::query()->where('status', OrderStatus::Shipped->value)->count();
        $deliveredOrders = Order::query()->where('status', OrderStatus::Delivered->value)->count();
        $cancelledOrders = Order::query()->where('status', OrderStatus::Cancelled->value)->count();
        $preordersCount = Order::query()->where('contains_preorder', true)->count();

        // 2. Inventory & Catalog
        $totalProducts = Product::query()->count();
        $lowStockProducts = Product::query()
            ->where('stock_quantity', '<=', 5)
            ->where('stock_quantity', '>', 0)
            ->count();
        $outOfStockProducts = Product::query()
            ->where('stock_quantity', '<=', 0)
            ->count();

        // 3. Customer & Content Stats
        $totalCustomers = Customer::query()->count();
        $newCustomersThisMonth = Customer::query()
            ->where('created_at', '>=', $startOfMonth)
            ->count();
        $totalAuthors = Author::query()->count();
        $totalPublishers = Publisher::query()->count();

        $pendingWithdrawals = \App\Models\PointWithdrawal::query()->where('status', 'pending')->count();
        $pendingWithdrawalsAmount = (float) \App\Models\PointWithdrawal::query()->where('status', 'pending')->sum('amount_bdt');

        $stats = [
            'total_sales' => $totalSales,
            'today_sales' => $todaySales,
            'month_sales' => $monthSales,
            'total_orders' => $totalOrders,
            'pending_orders' => $pendingOrders,
            'confirmed_orders' => $confirmedOrders,
            'processing_orders' => $processingOrders,
            'shipped_orders' => $shippedOrders,
            'delivered_orders' => $deliveredOrders,
            'cancelled_orders' => $cancelledOrders,
            'preorders' => $preordersCount,
            'total_products' => $totalProducts,
            'low_stock_products' => $lowStockProducts,
            'out_of_stock_products' => $outOfStockProducts,
            'total_customers' => $totalCustomers,
            'new_customers_this_month' => $newCustomersThisMonth,
            'total_authors' => $totalAuthors,
            'total_publishers' => $totalPublishers,
            'pending_withdrawals' => $pendingWithdrawals,
            'pending_withdrawals_amount' => $pendingWithdrawalsAmount,
        ];

        // 4. Monthly Trend Chart (Last 6 Months)
        $chartMonths = [];
        $salesTrend = [];
        $ordersTrend = [];

        for ($i = 5; $i >= 0; $i--) {
            $monthDate = Carbon::now()->subMonths($i);
            $chartMonths[] = $monthDate->format('M Y');

            $mStart = $monthDate->copy()->startOfMonth();
            $mEnd = $monthDate->copy()->endOfMonth();

            $mSales = (float) Order::query()
                ->where('status', '!=', OrderStatus::Cancelled->value)
                ->whereBetween('created_at', [$mStart, $mEnd])
                ->sum('grand_total');

            $mOrders = Order::query()
                ->whereBetween('created_at', [$mStart, $mEnd])
                ->count();

            $salesTrend[] = round($mSales, 2);
            $ordersTrend[] = $mOrders;
        }

        // 5. Recent Orders (Latest 6)
        $recentOrders = Order::query()
            ->with(['customer:id,name,email,phone'])
            ->latest('created_at')
            ->limit(6)
            ->get();

        // 6. Top Selling / Featured Books (Top 5)
        $topProducts = Product::query()
            ->with(['authors:id,name,name_bn', 'primaryImage', 'publisher:id,name'])
            ->withCount(['orderItems as total_sold' => function ($query) {
                $query->select(DB::raw('COALESCE(SUM(quantity), 0)'));
            }])
            ->orderByDesc('total_sold')
            ->limit(5)
            ->get();

        return view('admin::dashboard', compact(
            'stats',
            'chartMonths',
            'salesTrend',
            'ordersTrend',
            'recentOrders',
            'topProducts'
        ));
    }
}

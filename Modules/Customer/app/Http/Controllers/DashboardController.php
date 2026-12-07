<?php

namespace Modules\Customer\Http\Controllers;

use App\Enums\OrderStatus;
use Illuminate\Http\Request;
use Illuminate\View\View;

final class DashboardController
{
    public function __invoke(Request $request): View
    {
        /** @var \App\Models\Customer $customer */
        $customer = $request->user('customer');

        $customer->loadCount([
            'orders',
            'wishlistProducts',
            'reviews',
            'orders as pending_orders_count' => fn ($q) => $q->where('status', OrderStatus::Pending->value),
            'orders as preorders_count' => fn ($q) => $q->where('contains_preorder', true),
        ]);

        $preorderBalanceDue = (float) $customer->orders()
            ->where('contains_preorder', true)
            ->whereNotIn('status', [OrderStatus::Cancelled->value, OrderStatus::Refunded->value])
            ->sum('balance_due');

        $followedAuthorsCount = $customer->followedAuthors()->count();
        $followedPublishersCount = $customer->followedPublishers()->count();

        $stats = [
            'orders' => $customer->orders_count,
            'pending_orders' => $customer->pending_orders_count,
            'preorders' => $customer->preorders_count,
            'preorder_balance_due' => $preorderBalanceDue,
            'wishlist' => config('customer.features.wishlist') ? $customer->wishlist_products_count : 0,
            'reviews' => config('customer.features.reviews') ? $customer->reviews_count : 0,
            'followed_authors' => $followedAuthorsCount,
            'followed_publishers' => $followedPublishersCount,
        ];

        $recentOrders = $customer->orders()
            ->latest('placed_at')
            ->limit(5)
            ->get();

        $recentNotifications = $customer->notifications()
            ->latest()
            ->limit(5)
            ->get();

        return view('customer::dashboard', compact('customer', 'stats', 'recentOrders', 'recentNotifications'));
    }
}

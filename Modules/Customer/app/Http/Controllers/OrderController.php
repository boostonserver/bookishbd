<?php

declare(strict_types=1);

namespace Modules\Customer\Http\Controllers;

use App\Enums\OrderStatus;
use App\Exceptions\InvalidOrderTransitionException;
use App\Services\Orders\OrderStatusService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

final class OrderController
{
    public function index(Request $request): View
    {
        $customer = $request->user('customer');
        $type = $request->query('type') ?? $request->query('order_kind');

        $orders = $customer
            ->orders()
            ->when($type === 'preorder', fn ($q) => $q->where('contains_preorder', true))
            ->when($type === 'regular', fn ($q) => $q->where('contains_preorder', false))
            ->withCount('items')
            ->latest('placed_at')
            ->paginate(20)
            ->withQueryString();

        $regularCount = $customer->orders()->where('contains_preorder', false)->count();
        $preorderCount = $customer->orders()->where('contains_preorder', true)->count();
        $allCount = $regularCount + $preorderCount;

        return view('customer::orders.index', compact('orders', 'type', 'regularCount', 'preorderCount', 'allCount'));
    }

    public function show(Request $request, string $orderPublicId): View
    {
        $order = $request->user('customer')
            ->orders()
            ->where('public_id', $orderPublicId)
            ->with([
                'items.product.primaryImage',
                'items.preOrderConfiguration',
                'payments',
                'statusHistories' => fn ($query) => $query->where('is_customer_visible', true),
            ])
            ->firstOrFail();

        $canCancelPreOrder = $order->contains_preorder
            && in_array($order->status, [OrderStatus::Pending, OrderStatus::Confirmed], true)
            && $order->items
                ->where('line_type', 'preorder')
                ->every(function ($item): bool {
                    $configuration = $item->preOrderConfiguration;

                    return $configuration !== null
                        && $configuration->allow_customer_cancellation
                        && ($configuration->cancellation_until === null || $configuration->cancellation_until->isFuture());
                });

        return view('customer::orders.show', compact('order', 'canCancelPreOrder'));
    }

    public function cancel(
        Request $request,
        string $orderPublicId,
        OrderStatusService $statusService,
    ): RedirectResponse {
        $order = $request->user('customer')
            ->orders()
            ->where('public_id', $orderPublicId)
            ->firstOrFail();

        if (! $order->contains_preorder) {
            return back()->withErrors([
                'order' => 'Customer self-cancellation is available here only for pre-order orders.',
            ]);
        }

        if (! in_array($order->status, [OrderStatus::Pending, OrderStatus::Confirmed], true)) {
            return back()->withErrors([
                'order' => 'This pre-order can no longer be cancelled from the customer portal.',
            ]);
        }

        try {
            $updated = $statusService->change(
                order: $order,
                to: OrderStatus::Cancelled,
                actor: $request->user('customer'),
                note: 'Pre-order cancelled by customer.',
                extra: [
                    'is_customer_visible' => true,
                    'customer_initiated' => true,
                ],
            );
        } catch (InvalidOrderTransitionException $exception) {
            return back()->withErrors(['order' => $exception->getMessage()]);
        }

        $message = $updated->payment_status->value === 'refund_pending'
            ? 'Your pre-order was cancelled. Any refundable paid amount is now pending payment adjustment/refund processing.'
            : 'Your pre-order was cancelled successfully.';

        return back()->with('status', $message);
    }
}

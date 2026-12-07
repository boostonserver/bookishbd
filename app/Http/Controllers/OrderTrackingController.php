<?php

namespace App\Http\Controllers;

use App\Http\Requests\Storefront\TrackOrderRequest;
use App\Models\Order;
use App\Repositories\Order\OrderRepositoryInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

final class OrderTrackingController extends Controller
{
    public function show(Request $request): View
    {
        $requestedOrderNumber = mb_strtoupper(
            trim($request->string('order')->toString())
        );

        $recentOrder = $this->recentOrder($request);

        $recentOrderMatchesRequest = $recentOrder !== null
            && (
                $requestedOrderNumber === ''
                || hash_equals(
                    $recentOrder->order_number,
                    $requestedOrderNumber
                )
            );

        $prefillOrderNumber = $requestedOrderNumber !== ''
            ? $requestedOrderNumber
            : ($recentOrder?->order_number ?? '');

        /*
         * Never combine an order number supplied in the URL with a phone
         * number belonging to a different order stored in the session.
         */
        $prefillPhone = $recentOrderMatchesRequest
            ? $recentOrder->customer_phone
            : '';

        $autoLookup = $prefillOrderNumber !== ''
            && $prefillPhone !== ''
            && $recentOrderMatchesRequest;

        return view('orders.track', [
            'prefillOrderNumber' => $prefillOrderNumber,
            'prefillPhone' => $prefillPhone,
            'autoLookup' => $autoLookup,
            'recentOrder' => $recentOrderMatchesRequest ? $recentOrder : null,
            'recentInvoiceUrl' => $recentOrderMatchesRequest
                ? $request->session()->get('recent_invoice_url')
                : null,
        ]);
    }

    public function lookup(
        TrackOrderRequest $request,
        OrderRepositoryInterface $orders
    ): JsonResponse {
        $order = $orders->findForTracking(
            (string) $request->validated('order_number'),
            (string) $request->validated('phone'),
        );

        if (! $order) {
            return response()->json([
                'message' => 'অর্ডার পাওয়া যায়নি। অর্ডার নম্বর ও মোবাইল নম্বর মিলিয়ে দেখুন।',
                'errors' => [
                    'order' => [
                        'প্রদত্ত অর্ডার নম্বর ও মোবাইল নম্বর একই অর্ডারের সঙ্গে মেলেনি।',
                    ],
                ],
            ], 404);
        }

        return response()
            ->json([
                'data' => [
                    'order_number' => $order->order_number,
                    'customer_name' => $order->customer_name,
                    'status' => $order->status->value,
                    'status_label' => $order->status->label(),
                    'courier_name' => $order->courier_name,
                    'tracking_code' => $order->tracking_code,
                    'order_kind' => $order->order_kind,
                    'contains_preorder' => (bool) $order->contains_preorder,
                    'preorder_fulfillment_status' => $order->preorder_fulfillment_status,
                    'amount_due_now' => $order->amount_due_now,
                    'balance_due' => $order->balance_due,
                    'placed_at' => $order->placed_at?->toIso8601String(),
                    'histories' => $order->statusHistories
                        ->map(static fn ($history): array => [
                            'status' => $history->to_status->value,
                            'label' => $history->to_status->label(),
                            'note' => $history->note,
                            'created_at' => $history->created_at?->toIso8601String(),
                        ])
                        ->values(),
                ],
            ])
            ->header('Cache-Control', 'no-store, private');
    }

    public function invoice(Request $request, Order $order): View
    {
        $customer = $request->user('customer');
        $admin = $request->user('admin');
        $legacyUser = $request->user('web');

        $ownerAllowed = ($customer !== null && (int) $customer->getKey() === (int) $order->customer_id)
            || ($admin !== null && $admin->can('orders.view'))
            || ($legacyUser !== null && $order->user_id !== null && (int) $legacyUser->getKey() === (int) $order->user_id);

        $providedToken = $request->query('token');
        $tokenAllowed = is_string($providedToken)
            && $providedToken !== ''
            && hash_equals($order->access_token, $providedToken);

        abort_unless($ownerAllowed || $tokenAllowed, 403);

        return view('orders.invoice', [
            'order' => $order->load('items.preOrderConfiguration'),
        ]);
    }

    private function recentOrder(Request $request): ?Order
    {
        $orderId = $request->session()->get('recent_order_id');

        if (! is_numeric($orderId)) {
            return null;
        }

        return Order::query()
            ->select([
                'id',
                'order_number',
                'customer_phone',
            ])
            ->find((int) $orderId);
    }
}

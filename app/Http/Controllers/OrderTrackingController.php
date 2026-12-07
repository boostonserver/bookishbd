<?php

namespace App\Http\Controllers;

use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Http\Requests\Storefront\TrackOrderRequest;
use App\Models\Order;
use App\Models\OrderPayment;
use App\Repositories\Order\OrderRepositoryInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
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

        $incompletePaymentUrl = null;
        if (
            $recentOrderMatchesRequest
            && (
                $recentOrder->payment_status === PaymentStatus::Failed
                || (
                    $recentOrder->payment_method === PaymentMethod::BkashMerchant
                    && $recentOrder->payment_status === PaymentStatus::Pending
                )
            )
        ) {
            $incompletePaymentUrl = route('payments.status', [
                'order' => $recentOrder,
                'token' => $recentOrder->access_token,
            ]);
        }

        return view('orders.track', [
            'prefillOrderNumber' => $prefillOrderNumber,
            'prefillPhone' => $prefillPhone,
            'autoLookup' => $autoLookup,
            'recentOrder' => $recentOrderMatchesRequest ? $recentOrder : null,
            'recentInvoiceUrl' => $recentOrderMatchesRequest
                ? $request->session()->get('recent_invoice_url')
                : null,
            'incompletePaymentUrl' => $incompletePaymentUrl,
            'paymentQueryStatus' => trim((string) $request->query('payment', '')),
            'paymentQueryTrx' => trim((string) $request->query('trx', '')),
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

        $order->loadMissing('payments');
        /** @var OrderPayment|null $latestPayment */
        $latestPayment = $order->payments
            ->where('method', '!=', PaymentMethod::Wallet->value)
            ->sortByDesc('id')
            ->first();

        return response()
            ->json([
                'data' => [
                    'order_number' => $order->order_number,
                    'customer_name' => $order->customer_name,
                    'status' => $order->status->value,
                    'status_label' => $order->status->label(),
                    'payment_method' => $order->payment_method->value,
                    'payment_method_label' => $order->payment_method->bengaliLabel(),
                    'payment_status' => $order->payment_status->value,
                    'payment_status_label' => $this->paymentStatusBengali($order->payment_status),
                    'transaction_id' => $latestPayment?->provider_transaction_id,
                    'grand_total' => $order->grand_total,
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
            'order' => $order->load(['items.preOrderConfiguration', 'payments']),
        ]);
    }

    private function paymentStatusBengali(PaymentStatus $status): string
    {
        return match ($status) {
            PaymentStatus::Paid => 'পরিশোধিত',
            PaymentStatus::PartiallyPaid => 'আংশিক পরিশোধিত',
            PaymentStatus::Pending => 'যাচাইয়ের অপেক্ষায়',
            PaymentStatus::Failed => 'পেমেন্ট ব্যর্থ / বাতিল',
            PaymentStatus::Cancelled => 'বাতিল',
            PaymentStatus::RefundPending => 'রিফান্ড প্রক্রিয়াধীন',
            PaymentStatus::PartiallyRefunded => 'আংশিক রিফান্ড',
            PaymentStatus::Refunded => 'রিফান্ড সম্পন্ন',
            PaymentStatus::Unpaid => 'অপরিশোধিত (COD)',
        };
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
                'public_id',
                'order_number',
                'customer_phone',
                'payment_method',
                'payment_status',
                'access_token',
            ])
            ->find((int) $orderId);
    }
}

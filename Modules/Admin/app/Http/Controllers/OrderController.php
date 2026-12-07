<?php

namespace Modules\Admin\Http\Controllers;

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Exceptions\InvalidOrderTransitionException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Order\RecordOrderPaymentRequest;
use App\Http\Requests\Admin\Order\UpdateOrderStatusRequest;
use App\Http\Requests\Admin\Order\VerifyOrderPaymentRequest;
use App\Models\Order;
use App\Models\OrderPayment;
use App\Repositories\Order\OrderRepositoryInterface;
use App\Services\Orders\OrderPaymentService;
use App\Services\Orders\OrderStatusService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

final class OrderController extends Controller
{
    public function index(Request $request, OrderRepositoryInterface $orders): View
    {
        $paymentStatusOptions = array_merge(
            array_map(static fn (PaymentStatus $status): string => $status->value, PaymentStatus::cases()),
            ['pending_verification']
        );

        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:190'],
            'status' => ['nullable', Rule::enum(OrderStatus::class)],
            'payment_status' => ['nullable', Rule::in($paymentStatusOptions)],
            'payment_method' => ['nullable', Rule::enum(PaymentMethod::class)],
            'order_kind' => ['nullable', Rule::in(['regular', 'combo', 'preorder', 'mixed'])],
            'customer_type' => ['nullable', Rule::in(['registered', 'guest'])],
            'date_from' => ['nullable', 'date_format:Y-m-d'],
            'date_to' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:date_from'],
            'per_page' => ['nullable', 'integer', 'min:10', 'max:100'],
        ]);

        $paginator = $orders->cursorPaginateForAdmin($filters, (int) ($filters['per_page'] ?? 30));

        if ($request->ajax()) {
            return view('admin::orders.partials.table', ['orders' => $paginator]);
        }

        $rawCounts = (array) \Illuminate\Support\Facades\DB::table('orders')
            ->selectRaw("
                COUNT(*) as all_count,
                COUNT(CASE WHEN status = 'pending' THEN 1 END) as pending,
                COUNT(CASE WHEN status = 'confirmed' THEN 1 END) as confirmed,
                COUNT(CASE WHEN status IN ('processing', 'packed') THEN 1 END) as processing,
                COUNT(CASE WHEN status = 'shipped' THEN 1 END) as shipped,
                COUNT(CASE WHEN status = 'delivered' THEN 1 END) as delivered,
                COUNT(CASE WHEN status = 'cancelled' THEN 1 END) as cancelled,
                COUNT(CASE WHEN contains_preorder = 1 THEN 1 END) as preorder,
                COUNT(CASE WHEN payment_status = 'pending' AND payment_method IN ('bkash_personal', 'bank_transfer') THEN 1 END) as pending_verification,
                COUNT(CASE WHEN customer_id IS NOT NULL THEN 1 END) as registered,
                COUNT(CASE WHEN customer_id IS NULL THEN 1 END) as guest,
                COUNT(CASE WHEN DATE(placed_at) = CURRENT_DATE THEN 1 END) as today_orders,
                COALESCE(SUM(CASE WHEN DATE(placed_at) = CURRENT_DATE THEN grand_total ELSE 0 END), 0) as today_sales
            ")
            ->first();

        $statusCounts = [
            'all' => (int) ($rawCounts['all_count'] ?? 0),
            'pending' => (int) ($rawCounts['pending'] ?? 0),
            'confirmed' => (int) ($rawCounts['confirmed'] ?? 0),
            'processing' => (int) ($rawCounts['processing'] ?? 0),
            'shipped' => (int) ($rawCounts['shipped'] ?? 0),
            'delivered' => (int) ($rawCounts['delivered'] ?? 0),
            'cancelled' => (int) ($rawCounts['cancelled'] ?? 0),
            'preorder' => (int) ($rawCounts['preorder'] ?? 0),
            'pending_verification' => (int) ($rawCounts['pending_verification'] ?? 0),
            'registered' => (int) ($rawCounts['registered'] ?? 0),
            'guest' => (int) ($rawCounts['guest'] ?? 0),
            'today_orders' => (int) ($rawCounts['today_orders'] ?? 0),
            'today_sales' => (float) ($rawCounts['today_sales'] ?? 0),
        ];

        return view('admin::orders.index', [
            'orders' => $paginator,
            'statuses' => OrderStatus::cases(),
            'paymentStatuses' => PaymentStatus::cases(),
            'paymentMethods' => PaymentMethod::cases(),
            'filters' => $filters,
            'statusCounts' => $statusCounts,
        ]);
    }

    public function bulkAction(
        Request $request,
        OrderStatusService $statusService,
    ): RedirectResponse {
        $validated = $request->validate([
            'action' => ['required', 'string', 'in:confirm,process,ship,deliver,cancel,delete'],
            'order_ids' => ['required', 'array', 'min:1'],
            'order_ids.*' => ['required', 'integer', 'exists:orders,id'],
            'captcha_answer' => ['nullable', 'string'],
            'captcha_expected' => ['nullable', 'string'],
        ]);

        if ($validated['action'] === 'cancel' || $validated['action'] === 'delete') {
            $answer = trim((string) ($validated['captcha_answer'] ?? ''));
            $expected = trim((string) ($validated['captcha_expected'] ?? ''));
            if ($expected === '' || $answer !== $expected) {
                return back()->with('error', 'নিরাপত্তা ক্যাপচা সঠিক হয়নি! অ্যাকশন বাতিল করা হয়েছে।');
            }
        }

        if ($validated['action'] === 'delete') {
            $count = count($validated['order_ids']);
            Order::query()->whereIn('id', $validated['order_ids'])->delete();
            return back()->with('success', "{$count}টি অর্ডার ডাটাবেস থেকে স্থায়ীভাবে সম্পূর্ণ মুছে ফেলা হয়েছে।");
        }

        $targetStatus = match ($validated['action']) {
            'confirm' => OrderStatus::Confirmed,
            'process' => OrderStatus::Processing,
            'ship' => OrderStatus::Shipped,
            'deliver' => OrderStatus::Delivered,
            'cancel' => OrderStatus::Cancelled,
        };

        $orders = Order::query()->whereIn('id', $validated['order_ids'])->get();
        $successCount = 0;
        $skippedCount = 0;

        foreach ($orders as $order) {
            try {
                $statusService->change(
                    $order,
                    $targetStatus,
                    $request->user('admin'),
                    'Bulk action: ' . $validated['action'],
                    ['is_customer_visible' => true, 'force_preorder_cancellation' => true]
                );
                $successCount++;
            } catch (\Throwable $e) {
                $skippedCount++;
            }
        }

        $msg = "{$successCount}টি অর্ডার সফলভাবে {$targetStatus->label()} স্ট্যাটাসে পরিবর্তন করা হয়েছে।";
        if ($skippedCount > 0) {
            $msg .= " ({$skippedCount}টি অর্ডার ইনভ্যালিড ট্রানজিশনের কারণে স্কিপ করা হয়েছে)";
        }

        return back()->with('success', $msg);
    }

    public function pending(Request $request, OrderRepositoryInterface $orders): View
    {
        $request->merge(['status' => OrderStatus::Pending->value]);
        return $this->index($request, $orders);
    }

    public function show(Order $order): View
    {
        return view('admin::orders.show', [
            'order' => $order->load(['items.preOrderConfiguration', 'statusHistories.actor', 'payments']),
            'statuses' => OrderStatus::cases(),
        ]);
    }

    public function verifyPayment(
        VerifyOrderPaymentRequest $request,
        Order $order,
        OrderPayment $payment,
        OrderPaymentService $payments,
    ): RedirectResponse {
        abort_unless((int) $payment->order_id === (int) $order->getKey(), 404);

        $payments->verify(
            $order,
            $payment,
            $request->user('admin'),
            $request->validated('provider_transaction_id'),
            $request->validated('provider_reference'),
            $request->boolean('auto_confirm_order', false),
        );

        return back()->with('success', 'পেমেন্ট সফলভাবে অনুমোদন (Verify) করা হয়েছে এবং ব্যালেন্স আপডেট হয়েছে।');
    }

    public function rejectPayment(
        Request $request,
        Order $order,
        OrderPayment $payment,
        OrderPaymentService $payments,
    ): RedirectResponse {
        abort_unless((int) $payment->order_id === (int) $order->getKey(), 404);

        $validated = $request->validate([
            'reason' => ['required', 'string', 'min:3', 'max:500'],
        ], [
            'reason.required' => 'পেমেন্ট বাতিলের কারণ উল্লেখ করুন।',
        ]);

        $payments->reject(
            $order,
            $payment,
            $request->user('admin'),
            (string) $validated['reason'],
        );

        return back()->with('success', 'পেমেন্ট বাতিল (Reject) করা হয়েছে এবং অর্ডার হিস্ট্রিতে রেকর্ড করা হয়েছে।');
    }

    public function paymentProof(Order $order, OrderPayment $payment): BinaryFileResponse
    {
        abort_unless((int) $payment->order_id === (int) $order->getKey(), 404);

        $proof = (array) ($payment->provider_payload['proof'] ?? []);
        $disk = (string) ($proof['disk'] ?? 'local');
        $path = (string) ($proof['path'] ?? '');

        abort_if($path === '' || ! Storage::disk($disk)->exists($path), 404);

        $fullPath = Storage::disk($disk)->path($path);
        $mimeType = (string) ($proof['mime_type'] ?: @mime_content_type($fullPath) ?: 'application/octet-stream');
        $filename = (string) ($proof['original_name'] ?: basename($path));

        return response()->file($fullPath, [
            'Content-Type' => $mimeType,
            'Content-Disposition' => 'inline; filename="'.addslashes($filename).'"',
            'Cache-Control' => 'private, no-store, max-age=0',
        ]);
    }

    public function recordPayment(
        RecordOrderPaymentRequest $request,
        Order $order,
        OrderPaymentService $payments,
    ): RedirectResponse {
        $payments->record(
            $order,
            $request->user('admin'),
            PaymentMethod::from($request->validated('method')),
            (string) $request->validated('amount'),
            $request->validated('provider_transaction_id'),
            $request->validated('provider_reference'),
            $request->validated('note'),
        );

        return back()->with('success', 'Payment recorded and order balance recalculated.');
    }

    public function updateStatus(
        UpdateOrderStatusRequest $request,
        Order $order,
        OrderStatusService $statusService,
    ): JsonResponse {
        try {
            $updated = $statusService->change(
                $order,
                OrderStatus::from($request->validated('status')),
                $request->user('admin'),
                $request->validated('note'),
                $request->safe()->merge([
                    'is_customer_visible' => $request->boolean('is_customer_visible'),
                    'force_preorder_cancellation' => $request->boolean('force_preorder_cancellation'),
                ])->only([
                    'admin_note',
                    'courier_name',
                    'tracking_code',
                    'is_customer_visible',
                    'force_preorder_cancellation',
                ]),
            );

            return response()->json([
                'message' => 'Order status updated.',
                'data' => [
                    'status' => $updated->status->value,
                    'label' => $updated->status->label(),
                ],
            ]);
        } catch (InvalidOrderTransitionException $exception) {
            return response()->json(['message' => $exception->getMessage()], 422);
        }
    }
}

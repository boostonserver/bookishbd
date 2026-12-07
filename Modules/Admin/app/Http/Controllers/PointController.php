<?php

declare(strict_types=1);

namespace Modules\Admin\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\CustomerPointTransaction;
use App\Models\Order;
use App\Models\PointWithdrawal;
use App\Models\Setting;
use App\Services\Points\PointService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class PointController extends Controller
{
    public function __construct(
        private readonly PointService $pointService
    ) {}

    /**
     * Display point withdrawal requests.
     */
    public function withdrawals(Request $request): View
    {
        $status = $request->query('status', 'all');
        $search = trim((string) $request->query('search', ''));

        $query = PointWithdrawal::query()
            ->with(['customer', 'processor'])
            ->latest('id');

        if ($status !== 'all' && in_array($status, ['pending', 'approved', 'rejected'], true)) {
            $query->where('status', $status);
        }

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('public_id', 'like', "%{$search}%")
                    ->orWhere('account_number', 'like', "%{$search}%")
                    ->orWhere('admin_trx_id', 'like', "%{$search}%")
                    ->orWhereHas('customer', function ($cq) use ($search) {
                        $cq->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%")
                            ->orWhere('phone', 'like', "%{$search}%");
                    });
            });
        }

        $withdrawals = $query->paginate(20)->withQueryString();

        $counts = [
            'all' => PointWithdrawal::count(),
            'pending' => PointWithdrawal::where('status', PointWithdrawal::STATUS_PENDING)->count(),
            'approved' => PointWithdrawal::where('status', PointWithdrawal::STATUS_APPROVED)->count(),
            'rejected' => PointWithdrawal::where('status', PointWithdrawal::STATUS_REJECTED)->count(),
            'pending_amount' => PointWithdrawal::where('status', PointWithdrawal::STATUS_PENDING)->sum('amount_bdt'),
        ];

        return view('admin::points.withdrawals', compact('withdrawals', 'status', 'search', 'counts'));
    }

    /**
     * Approve a withdrawal request.
     */
    public function approveWithdrawal(Request $request, PointWithdrawal $withdrawal): RedirectResponse
    {
        $validated = $request->validate([
            'admin_trx_id' => ['required', 'string', 'max:120'],
            'admin_note' => ['nullable', 'string', 'max:500'],
        ], [
            'admin_trx_id.required' => 'বিকাশ/নগদ/ব্যাংক পেমেন্টের ট্রানজেকশন আইডি (TrxID) দিন।',
        ]);

        try {
            $this->pointService->approveWithdrawal(
                $withdrawal,
                $request->user('admin'),
                $validated['admin_trx_id'],
                $validated['admin_note'] ?? null
            );

            return back()->with('success', "উত্তোলন আবেদন #{$withdrawal->public_id} সফলভাবে অনুমোদিত এবং পেইড হিসেবে চিহ্নিত হয়েছে!");
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Reject a withdrawal request and refund points.
     */
    public function rejectWithdrawal(Request $request, PointWithdrawal $withdrawal): RedirectResponse
    {
        $validated = $request->validate([
            'reason' => ['required', 'string', 'max:500'],
        ], [
            'reason.required' => 'বাতিল করার কারণ উল্লেখ করুন।',
        ]);

        try {
            $this->pointService->rejectWithdrawal(
                $withdrawal,
                $request->user('admin'),
                $validated['reason']
            );

            return back()->with('success', "উত্তোলন আবেদন #{$withdrawal->public_id} বাতিল করা হয়েছে এবং পয়েন্ট গ্রাহকের একাউন্টে ফেরত দেওয়া হয়েছে।");
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Display point configuration settings page.
     */
    public function settings(): View
    {
        $settings = [
            'points_enabled' => (bool) setting('points_enabled', true),
            'points_per_100_taka' => (int) setting('points_per_100_taka', 100),
            'taka_per_100_points' => (float) setting('taka_per_100_points', 10.00),
            'points_min_withdrawal' => (int) setting('points_min_withdrawal', 100),
            'points_credit_status' => (string) setting('points_credit_status', 'delivered'),
            'points_auto_link_guest_orders' => (bool) setting('points_auto_link_guest_orders', true),
            'points_admin_notify_email' => (string) setting('points_admin_notify_email', ''),
        ];

        return view('admin::points.settings', compact('settings'));
    }

    /**
     * Update point configuration settings.
     */
    public function updateSettings(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'points_enabled' => ['required', 'boolean'],
            'points_per_100_taka' => ['required', 'integer', 'min:1', 'max:10000'],
            'taka_per_100_points' => ['required', 'numeric', 'min:0.01', 'max:10000'],
            'points_min_withdrawal' => ['required', 'integer', 'min:1', 'max:100000'],
            'points_credit_status' => ['required', 'string', 'in:delivered,confirmed'],
            'points_auto_link_guest_orders' => ['required', 'boolean'],
            'points_admin_notify_email' => ['nullable', 'email', 'max:190'],
        ]);

        foreach ($validated as $key => $value) {
            Setting::updateOrCreate(
                ['key' => $key],
                [
                    'group' => 'points',
                    'value' => (string) $value,
                    'is_public' => in_array($key, ['points_enabled', 'points_per_100_taka', 'taka_per_100_points', 'points_min_withdrawal'], true),
                ]
            );
        }

        Cache::forget('application_settings:v1');

        return back()->with('success', 'পয়েন্ট সিস্টেমের সকল অপশন ও সেটিংস সফলভাবে আপডেট করা হয়েছে।');
    }

    /**
     * Display customer point ledger overview.
     */
    public function customers(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $query = Customer::query()->latest('point_balance');

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $customers = $query->paginate(20)->withQueryString();

        $stats = [
            'total_customers_with_points' => Customer::where('point_balance', '>', 0)->count(),
            'total_circulating_points' => Customer::sum('point_balance'),
            'circulating_value_bdt' => $this->pointService->convertPointsToTaka((int) Customer::sum('point_balance')),
            'total_withdrawn_paid' => PointWithdrawal::where('status', 'approved')->sum('amount_bdt'),
        ];

        return view('admin::points.customers', compact('customers', 'search', 'stats'));
    }

    /**
     * Search customers via AJAX for order transfer.
     */
    public function searchCustomers(Request $request): JsonResponse
    {
        $q = trim((string) $request->query('q', ''));
        if (empty($q)) {
            return response()->json([]);
        }

        $customers = Customer::query()
            ->where('name', 'like', "%{$q}%")
            ->orWhere('email', 'like', "%{$q}%")
            ->orWhere('phone', 'like', "%{$q}%")
            ->limit(10)
            ->get(['id', 'name', 'phone', 'email', 'point_balance']);

        return response()->json($customers);
    }

    /**
     * Transfer an unassigned/guest order to a customer.
     */
    public function transferOrder(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'order_id' => ['required', 'exists:orders,id'],
            'customer_id' => ['required', 'exists:customers,id'],
        ]);

        $order = Order::findOrFail($validated['order_id']);
        $customer = Customer::findOrFail($validated['customer_id']);

        $this->pointService->transferOrderToCustomer($order, $customer);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => "অর্ডার #{$order->order_number} সফলভাবে {$customer->name}-এর অ্যাকাউন্টে ট্রান্সফার করা হয়েছে।",
            ]);
        }

        return back()->with('success', "অর্ডার #{$order->order_number} সফলভাবে {$customer->name}-এর অ্যাকাউন্টে ট্রান্সফার করা হয়েছে এবং পয়েন্ট লিঙ্ক করা হয়েছে।");
    }
}

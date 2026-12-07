<?php

declare(strict_types=1);

namespace Modules\Admin\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\CustomerWalletWithdrawal;
use App\Services\Wallet\WalletService;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WalletWithdrawalController extends Controller
{
    public function __construct(
        private readonly WalletService $walletService
    ) {}

    /**
     * Display wallet withdrawal requests.
     */
    public function index(Request $request): View
    {
        $status = $request->query('status', 'all');
        $search = trim((string) $request->query('search', ''));

        $query = CustomerWalletWithdrawal::query()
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
            'all' => CustomerWalletWithdrawal::count(),
            'pending' => CustomerWalletWithdrawal::where('status', CustomerWalletWithdrawal::STATUS_PENDING)->count(),
            'approved' => CustomerWalletWithdrawal::where('status', CustomerWalletWithdrawal::STATUS_APPROVED)->count(),
            'rejected' => CustomerWalletWithdrawal::where('status', CustomerWalletWithdrawal::STATUS_REJECTED)->count(),
            'pending_amount' => (float) CustomerWalletWithdrawal::where('status', CustomerWalletWithdrawal::STATUS_PENDING)->sum('amount'),
        ];

        return view('admin::wallet.withdrawals', compact('withdrawals', 'status', 'search', 'counts'));
    }

    /**
     * Approve a wallet withdrawal request.
     */
    public function approve(Request $request, CustomerWalletWithdrawal $withdrawal): RedirectResponse
    {
        $validated = $request->validate([
            'admin_trx_id' => ['required', 'string', 'max:120'],
            'admin_note' => ['nullable', 'string', 'max:500'],
        ], [
            'admin_trx_id.required' => 'বিকাশ/নগদ/ব্যাংক পেমেন্টের ট্রানজেকশন আইডি (TrxID) দিন।',
        ]);

        try {
            $this->walletService->approveWithdrawal(
                $withdrawal,
                $request->user('admin'),
                $validated['admin_trx_id'],
                $validated['admin_note'] ?? null
            );

            return back()->with('success', "ওয়ালেট উত্তোলন আবেদন #{$withdrawal->public_id} সফলভাবে অনুমোদিত এবং পরিশোধিত হয়েছে!");
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Reject a wallet withdrawal request and refund amount back to customer's wallet.
     */
    public function reject(Request $request, CustomerWalletWithdrawal $withdrawal): RedirectResponse
    {
        $validated = $request->validate([
            'rejection_reason' => ['required', 'string', 'max:500'],
        ], [
            'rejection_reason.required' => 'আবেদন বাতিলের সুনির্দিষ্ট কারণ লিখুন।',
        ]);

        try {
            $this->walletService->rejectWithdrawal(
                $withdrawal,
                $request->user('admin'),
                $validated['rejection_reason']
            );

            return back()->with('success', "আবেদন #{$withdrawal->public_id} বাতিল করা হয়েছে এবং ৳" . number_format((float) $withdrawal->amount, 2) . " গ্রাহকের ওয়ালেটে ফেরত দেওয়া হয়েছে।");
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}

<?php

declare(strict_types=1);

namespace Modules\Customer\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Services\Wallet\WalletService;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WalletController extends Controller
{
    public function __construct(
        private readonly WalletService $walletService
    ) {}

    public function index(Request $request): View
    {
        /** @var Customer $customer */
        $customer = $request->user('customer');

        $walletBalance = (float) ($customer->wallet_balance ?? 0.00);
        $totalCredited = (float) $customer->walletTransactions()->where('amount', '>', 0)->sum('amount');
        $totalSpent = abs((float) $customer->walletTransactions()->where('amount', '<', 0)->sum('amount'));
        $totalWithdrawnPaid = (float) $customer->walletWithdrawals()->where('status', 'approved')->sum('amount');
        $pendingWithdrawalAmount = (float) $customer->walletWithdrawals()->where('status', 'pending')->sum('amount');

        $transactions = $customer->walletTransactions()
            ->latest('id')
            ->paginate(15, ['*'], 'transactions_page');

        $withdrawals = $customer->walletWithdrawals()
            ->latest('id')
            ->paginate(10, ['*'], 'withdrawals_page');

        $minWithdrawal = $this->walletService->getMinWithdrawalAmount();
        $isCheckoutEnabled = $this->walletService->isCheckoutPaymentEnabled();
        $isRegistrationBonusEnabled = $this->walletService->isRegistrationBonusEnabled();
        $bonusAmount = $this->walletService->getRegistrationBonusAmount();

        return view('customer::wallet.index', compact(
            'customer',
            'walletBalance',
            'totalCredited',
            'totalSpent',
            'totalWithdrawnPaid',
            'pendingWithdrawalAmount',
            'transactions',
            'withdrawals',
            'minWithdrawal',
            'isCheckoutEnabled',
            'isRegistrationBonusEnabled',
            'bonusAmount'
        ));
    }

    public function withdraw(Request $request): RedirectResponse
    {
        /** @var Customer $customer */
        $customer = $request->user('customer');

        $minAmount = $this->walletService->getMinWithdrawalAmount();

        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'min:' . $minAmount],
            'payment_method' => ['required', 'string', 'in:bkash,nagad,rocket,bank'],
            'account_number' => ['required', 'string', 'max:100'],
            'account_details' => ['nullable', 'string', 'max:500'],
        ], [
            'amount.min' => "সর্বনিম্ন ৳ " . number_format($minAmount, 2) . " উত্তোলন করতে পারবেন।",
            'payment_method.in' => 'অনুগ্রহ করে বৈধ পেমেন্ট মাধ্যম সিলেক্ট করুন।',
            'account_number.required' => 'টাকা পাওয়ার একাউন্ট নম্বর দিন।',
        ]);

        try {
            $withdrawal = $this->walletService->requestWithdrawal(
                $customer,
                (float) $validated['amount'],
                $validated['payment_method'],
                $validated['account_number'],
                $validated['account_details'] ?? null
            );

            return back()->with('success', "আপনার ৳ " . number_format((float) $withdrawal->amount, 2) . " উত্তোলনের আবেদন সফলভাবে গ্রহণ করা হয়েছে! অ্যাডমিন যাচাই করে আপনার নম্বরে টাকা পাঠিয়ে দেবেন।");
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage())->withInput();
        }
    }
}

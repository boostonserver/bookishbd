<?php

declare(strict_types=1);

namespace Modules\Customer\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Services\Points\PointService;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PointController extends Controller
{
    public function __construct(
        private readonly PointService $pointService
    ) {}

    public function index(Request $request): View
    {
        /** @var Customer $customer */
        $customer = $request->user('customer');

        $pointBalance = (int) $customer->point_balance;
        $takaEquivalent = $this->pointService->convertPointsToTaka($pointBalance);
        $totalEarned = (int) $customer->pointTransactions()->where('points', '>', 0)->sum('points');
        $totalWithdrawnBdt = (float) $customer->pointWithdrawals()->where('status', 'approved')->sum('amount_bdt');
        $pendingWithdrawalPoints = (int) $customer->pointWithdrawals()->where('status', 'pending')->sum('points_requested');

        $transactions = $customer->pointTransactions()
            ->with(['order', 'withdrawal'])
            ->latest('id')
            ->paginate(15, ['*'], 'transactions_page');

        $withdrawals = $customer->pointWithdrawals()
            ->latest('id')
            ->paginate(10, ['*'], 'withdrawals_page');

        $minPoints = $this->pointService->getMinWithdrawalPoints();
        $pointsPer100Taka = $this->pointService->getPointsPer100Taka();
        $takaPer100Points = $this->pointService->getTakaPer100Points();

        return view('customer::points.index', compact(
            'customer',
            'pointBalance',
            'takaEquivalent',
            'totalEarned',
            'totalWithdrawnBdt',
            'pendingWithdrawalPoints',
            'transactions',
            'withdrawals',
            'minPoints',
            'pointsPer100Taka',
            'takaPer100Points'
        ));
    }

    public function withdraw(Request $request): RedirectResponse
    {
        /** @var Customer $customer */
        $customer = $request->user('customer');

        $minPoints = $this->pointService->getMinWithdrawalPoints();

        $validated = $request->validate([
            'points' => ['required', 'integer', 'min:' . $minPoints],
            'payment_method' => ['required', 'string', 'in:bkash,nagad,rocket,bank'],
            'account_number' => ['required', 'string', 'max:100'],
            'account_details' => ['nullable', 'string', 'max:500'],
        ], [
            'points.min' => "সর্বনিম্ন {$minPoints} পয়েন্ট উত্তোলন করতে পারবেন।",
            'payment_method.in' => 'অনুগ্রহ করে বৈধ পেমেন্ট মাধ্যম সিলেক্ট করুন।',
            'account_number.required' => 'টাকা পাওয়ার একাউন্ট নম্বর দিন।',
        ]);

        try {
            $withdrawal = $this->pointService->requestWithdrawal(
                $customer,
                (int) $validated['points'],
                $validated['payment_method'],
                $validated['account_number'],
                $validated['account_details'] ?? null
            );

            return back()->with('success', "আপনার {$withdrawal->points_requested} পয়েন্ট (৳" . number_format((float) $withdrawal->amount_bdt, 2) . ") উত্তোলনের আবেদন সফলভাবে গ্রহণ করা হয়েছে! অ্যাডমিন যাচাই করে আপনার নম্বরে টাকা পাঠাবেন।");
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage())->withInput();
        }
    }
}

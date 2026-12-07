<?php

declare(strict_types=1);

namespace App\Services\Wallet;

use App\Mail\WalletWithdrawalRequestedAdminMail;
use App\Models\Admin;
use App\Models\Customer;
use App\Models\CustomerWalletTransaction;
use App\Models\CustomerWalletWithdrawal;
use App\Services\Mail\SafeMailService;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class WalletService
{
    /**
     * Check if the customer wallet system is globally enabled.
     */
    public function isEnabled(): bool
    {
        return (bool) setting('wallet_enabled', true);
    }

    /**
     * Check if new account registration bonus is enabled.
     */
    public function isRegistrationBonusEnabled(): bool
    {
        return (bool) setting('registration_bonus_enabled', true);
    }

    /**
     * Get the configured registration bonus amount in BDT.
     */
    public function getRegistrationBonusAmount(): float
    {
        return max(0.0, (float) setting('registration_bonus_amount', 50.00));
    }

    /**
     * Check if paying with wallet at checkout is enabled.
     */
    public function isCheckoutPaymentEnabled(): bool
    {
        return (bool) setting('wallet_checkout_enabled', true);
    }

    /**
     * Get minimum wallet withdrawal amount in BDT.
     */
    public function getMinWithdrawalAmount(): float
    {
        return max(1.0, (float) setting('wallet_min_withdrawal', 100.00));
    }

    /**
     * Get customer's current wallet balance.
     */
    public function getBalance(Customer $customer): float
    {
        return (float) ($customer->wallet_balance ?? 0.00);
    }

    /**
     * Check if a customer has already received a registration bonus.
     */
    public function hasReceivedRegistrationBonus(Customer $customer): bool
    {
        return CustomerWalletTransaction::query()
            ->where('customer_id', $customer->id)
            ->where('type', 'registration_bonus')
            ->exists();
    }

    /**
     * Award registration bonus to a newly registered customer.
     */
    public function awardRegistrationBonus(Customer $customer): ?CustomerWalletTransaction
    {
        if (!$this->isEnabled() || !$this->isRegistrationBonusEnabled()) {
            return null;
        }

        $bonusAmount = $this->getRegistrationBonusAmount();
        if ($bonusAmount <= 0) {
            return null;
        }

        if ($this->hasReceivedRegistrationBonus($customer)) {
            return null;
        }

        return $this->credit(
            $customer,
            $bonusAmount,
            'registration_bonus',
            'নতুন অ্যাকাউন্ট রেজিস্ট্রেশন ওয়েলকাম বোনাস (Welcome Bonus)'
        );
    }

    /**
     * Credit funds to a customer's wallet.
     *
     * @throws Exception
     */
    public function credit(
        Customer $customer,
        float $amount,
        string $type,
        string $description,
        ?string $referenceId = null
    ): CustomerWalletTransaction {
        if ($amount <= 0) {
            throw new Exception('ক্রেডিট অ্যামাউন্ট অবশ্যই শূন্যের বেশি হতে হবে।');
        }

        return DB::transaction(function () use ($customer, $amount, $type, $description, $referenceId) {
            /** @var Customer $lockedCustomer */
            $lockedCustomer = Customer::query()->lockForUpdate()->find($customer->id);
            if (!$lockedCustomer) {
                throw new Exception('গ্রাহক অ্যাকাউন্ট পাওয়া যায়নি।');
            }

            $currentBalance = (float) $lockedCustomer->wallet_balance;
            $newBalance = round($currentBalance + $amount, 2);

            $lockedCustomer->update(['wallet_balance' => $newBalance]);

            $transaction = CustomerWalletTransaction::create([
                'customer_id' => $lockedCustomer->id,
                'type' => $type,
                'amount' => round($amount, 2),
                'balance_after' => $newBalance,
                'reference_id' => $referenceId,
                'description' => $description,
            ]);

            Log::info("Wallet Credited: Customer #{$lockedCustomer->id}, Amount: +{$amount}, New Balance: {$newBalance}, Type: {$type}");

            return $transaction;
        });
    }

    /**
     * Debit funds from a customer's wallet.
     *
     * @throws Exception
     */
    public function debit(
        Customer $customer,
        float $amount,
        string $type,
        string $description,
        ?string $referenceId = null
    ): CustomerWalletTransaction {
        if ($amount <= 0) {
            throw new Exception('ডেবিট অ্যামাউন্ট অবশ্যই শূন্যের বেশি হতে হবে।');
        }

        return DB::transaction(function () use ($customer, $amount, $type, $description, $referenceId) {
            /** @var Customer $lockedCustomer */
            $lockedCustomer = Customer::query()->lockForUpdate()->find($customer->id);
            if (!$lockedCustomer) {
                throw new Exception('গ্রাহক অ্যাকাউন্ট পাওয়া যায়নি।');
            }

            $currentBalance = (float) $lockedCustomer->wallet_balance;
            if ($currentBalance < $amount) {
                throw new Exception("অপর্যাপ্ত ওয়ালেট ব্যালেন্স। আপনার বর্তমান ব্যালেন্স ৳ " . number_format($currentBalance, 2));
            }

            $newBalance = round($currentBalance - $amount, 2);

            $lockedCustomer->update(['wallet_balance' => $newBalance]);

            $transaction = CustomerWalletTransaction::create([
                'customer_id' => $lockedCustomer->id,
                'type' => $type,
                'amount' => -round($amount, 2),
                'balance_after' => $newBalance,
                'reference_id' => $referenceId,
                'description' => $description,
            ]);

            Log::info("Wallet Debited: Customer #{$lockedCustomer->id}, Amount: -{$amount}, New Balance: {$newBalance}, Type: {$type}");

            return $transaction;
        });
    }

    /**
     * Customer requests a cash withdrawal from their wallet balance.
     */
    public function requestWithdrawal(
        Customer $customer,
        float $amount,
        string $paymentMethod,
        string $accountNumber,
        ?string $accountDetails = null
    ): CustomerWalletWithdrawal {
        if (!$this->isEnabled()) {
            throw new Exception('ওয়ালেট সিস্টেম বর্তমানে বন্ধ রয়েছে।');
        }

        $minAmount = $this->getMinWithdrawalAmount();
        if ($amount < $minAmount) {
            throw new Exception("সর্বনিম্ন ৳ " . number_format($minAmount, 2) . " উত্তোলন করতে পারবেন।");
        }

        $withdrawal = DB::transaction(function () use ($customer, $amount, $paymentMethod, $accountNumber, $accountDetails) {
            /** @var Customer $lockedCustomer */
            $lockedCustomer = Customer::query()->lockForUpdate()->find($customer->id);
            if (!$lockedCustomer) {
                throw new Exception('গ্রাহক অ্যাকাউন্ট পাওয়া যায়নি।');
            }

            $currentBalance = (float) $lockedCustomer->wallet_balance;
            if ($currentBalance < $amount) {
                throw new Exception("অপর্যাপ্ত ওয়ালেট ব্যালেন্স। আপনার বর্তমান ব্যালেন্স ৳ " . number_format($currentBalance, 2));
            }

            $withdrawal = CustomerWalletWithdrawal::create([
                'customer_id' => $lockedCustomer->id,
                'amount' => round($amount, 2),
                'payment_method' => $paymentMethod,
                'account_number' => $accountNumber,
                'account_details' => $accountDetails,
                'status' => CustomerWalletWithdrawal::STATUS_PENDING,
            ]);

            $newBalance = round($currentBalance - $amount, 2);
            $lockedCustomer->update(['wallet_balance' => $newBalance]);

            CustomerWalletTransaction::create([
                'customer_id' => $lockedCustomer->id,
                'type' => 'withdrawal',
                'amount' => -round($amount, 2),
                'balance_after' => $newBalance,
                'reference_id' => $withdrawal->public_id,
                'description' => "ক্যাশ উত্তোলন আবেদন (#{$withdrawal->public_id})",
            ]);

            return $withdrawal;
        });

        // Send notification email to admin
        $this->notifyAdminOfWithdrawal($withdrawal);

        return $withdrawal;
    }

    /**
     * Admin approves a wallet withdrawal request after disbursing funds.
     */
    public function approveWithdrawal(
        CustomerWalletWithdrawal $withdrawal,
        Admin $admin,
        ?string $trxId = null,
        ?string $adminNote = null
    ): CustomerWalletWithdrawal {
        if (!$withdrawal->isPending()) {
            throw new Exception('শুধুমাত্র অপেক্ষমান (Pending) আবেদন অনুমোদন করা যাবে।');
        }

        return DB::transaction(function () use ($withdrawal, $admin, $trxId, $adminNote) {
            $withdrawal->update([
                'status' => CustomerWalletWithdrawal::STATUS_APPROVED,
                'admin_trx_id' => $trxId,
                'admin_note' => $adminNote,
                'processed_by' => $admin->id,
                'processed_at' => now(),
            ]);

            return $withdrawal->fresh();
        });
    }

    /**
     * Admin rejects a wallet withdrawal request and refunds amount back to customer's wallet.
     */
    public function rejectWithdrawal(
        CustomerWalletWithdrawal $withdrawal,
        Admin $admin,
        string $reason
    ): CustomerWalletWithdrawal {
        if (!$withdrawal->isPending()) {
            throw new Exception('শুধুমাত্র অপেক্ষমান (Pending) আবেদন বাতিল করা যাবে।');
        }

        return DB::transaction(function () use ($withdrawal, $admin, $reason) {
            /** @var Customer $customer */
            $customer = Customer::query()->lockForUpdate()->find($withdrawal->customer_id);

            $refundAmount = (float) $withdrawal->amount;
            $newBalance = round((float) $customer->wallet_balance + $refundAmount, 2);
            $customer->update(['wallet_balance' => $newBalance]);

            CustomerWalletTransaction::create([
                'customer_id' => $customer->id,
                'type' => 'order_refund',
                'amount' => $refundAmount,
                'balance_after' => $newBalance,
                'reference_id' => $withdrawal->public_id,
                'description' => "উত্তোলন বাতিল ও ওয়ালেটে রিফান্ড: {$reason}",
            ]);

            $withdrawal->update([
                'status' => CustomerWalletWithdrawal::STATUS_REJECTED,
                'admin_note' => $reason,
                'processed_by' => $admin->id,
                'processed_at' => now(),
            ]);

            return $withdrawal->fresh();
        });
    }

    /**
     * Dispatch email notification to admin using SafeMailService.
     */
    protected function notifyAdminOfWithdrawal(CustomerWalletWithdrawal $withdrawal): void
    {
        try {
            $adminEmail = trim((string) setting('points_admin_notify_email', ''));
            if (empty($adminEmail)) {
                $adminEmail = (string) (config('mail.from.address') ?: 'admin@granthobazar.com');
            }

            SafeMailService::send($adminEmail, new WalletWithdrawalRequestedAdminMail($withdrawal));
        } catch (\Throwable $e) {
            Log::warning('[WalletService] Failed to notify admin of wallet withdrawal: ' . $e->getMessage());
        }
    }
}

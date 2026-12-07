<?php

declare(strict_types=1);

namespace App\Services\Points;

use App\Mail\PointWithdrawalRequestedAdminMail;
use App\Models\Admin;
use App\Models\Customer;
use App\Models\CustomerPointTransaction;
use App\Models\Order;
use App\Models\PointWithdrawal;
use App\Services\SafeMailService;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PointService
{
    /**
     * Check if the point loyalty system is globally enabled.
     */
    public function isEnabled(): bool
    {
        return (bool) setting('points_enabled', true);
    }

    /**
     * Get points awarded per 100 Taka spent.
     */
    public function getPointsPer100Taka(): int
    {
        return max(1, (int) setting('points_per_100_taka', 100));
    }

    /**
     * Get Taka cash value per 100 points redeemed.
     */
    public function getTakaPer100Points(): float
    {
        return max(0.01, (float) setting('taka_per_100_points', 10.00));
    }

    /**
     * Get minimum points required to request a withdrawal.
     */
    public function getMinWithdrawalPoints(): int
    {
        return max(1, (int) setting('points_min_withdrawal', 100));
    }

    /**
     * Calculate points earned for a given order subtotal.
     */
    public function calculatePointsForAmount(float $subtotal): int
    {
        if ($subtotal <= 0) {
            return 0;
        }

        return (int) round(($subtotal / 100) * $this->getPointsPer100Taka());
    }

    /**
     * Convert points to cash Taka.
     */
    public function convertPointsToTaka(int $points): float
    {
        if ($points <= 0) {
            return 0.0;
        }

        return round(($points / 100) * $this->getTakaPer100Points(), 2);
    }

    /**
     * Award points to a customer for a qualifying order.
     */
    public function awardPointsForOrder(Order $order): ?CustomerPointTransaction
    {
        if (!$this->isEnabled()) {
            return null;
        }

        if (empty($order->customer_id) || $order->points_awarded) {
            return null;
        }

        $points = $this->calculatePointsForAmount((float) $order->subtotal);
        if ($points <= 0) {
            return null;
        }

        return DB::transaction(function () use ($order, $points) {
            /** @var Customer $customer */
            $customer = Customer::lockForUpdate()->find($order->customer_id);
            if (!$customer) {
                return null;
            }

            $newBalance = $customer->point_balance + $points;
            $customer->update(['point_balance' => $newBalance]);

            $order->update([
                'points_awarded' => true,
                'points_amount' => $points,
            ]);

            return CustomerPointTransaction::create([
                'customer_id' => $customer->id,
                'order_id' => $order->id,
                'type' => 'earned_order',
                'points' => $points,
                'balance_after' => $newBalance,
                'description' => "অর্ডার #{$order->order_number} সফল ডেলিভারি থেকে অর্জিত পয়েন্ট",
            ]);
        });
    }

    /**
     * Reverse/refund points awarded for an order if it is cancelled or refunded.
     */
    public function refundPointsForOrder(Order $order): ?CustomerPointTransaction
    {
        if (!$order->points_awarded || empty($order->customer_id) || empty($order->points_amount)) {
            return null;
        }

        return DB::transaction(function () use ($order) {
            /** @var Customer $customer */
            $customer = Customer::lockForUpdate()->find($order->customer_id);
            if (!$customer) {
                return null;
            }

            $pointsToDeduct = (int) $order->points_amount;
            $newBalance = max(0, $customer->point_balance - $pointsToDeduct);
            $customer->update(['point_balance' => $newBalance]);

            $order->update([
                'points_awarded' => false,
            ]);

            return CustomerPointTransaction::create([
                'customer_id' => $customer->id,
                'order_id' => $order->id,
                'type' => 'refunded',
                'points' => -$pointsToDeduct,
                'balance_after' => $newBalance,
                'description' => "অর্ডার #{$order->order_number} বাতিল/রিফান্ডের প্রেক্ষিতে পয়েন্ট কর্তন",
            ]);
        });
    }

    /**
     * Customer requests a cash withdrawal of their points.
     */
    public function requestWithdrawal(
        Customer $customer,
        int $points,
        string $paymentMethod,
        string $accountNumber,
        ?string $accountDetails = null
    ): PointWithdrawal {
        if (!$this->isEnabled()) {
            throw new Exception('পয়েন্ট সিস্টেম বর্তমানে বন্ধ আছে।');
        }

        $minPoints = $this->getMinWithdrawalPoints();
        if ($points < $minPoints) {
            throw new Exception("সর্বনিম্ন {$minPoints} পয়েন্ট উত্তোলন করতে পারবেন।");
        }

        $withdrawal = DB::transaction(function () use ($customer, $points, $paymentMethod, $accountNumber, $accountDetails) {
            /** @var Customer $lockedCustomer */
            $lockedCustomer = Customer::lockForUpdate()->find($customer->id);

            if ($lockedCustomer->point_balance < $points) {
                throw new Exception('আপনার একাউন্টে পর্যাপ্ত পয়েন্ট নেই। বর্তমান ব্যালেন্স: ' . number_format($lockedCustomer->point_balance));
            }

            $amountBdt = $this->convertPointsToTaka($points);
            $rate = round($this->getTakaPer100Points() / 100, 4);

            $withdrawal = PointWithdrawal::create([
                'customer_id' => $lockedCustomer->id,
                'points_requested' => $points,
                'amount_bdt' => $amountBdt,
                'conversion_rate' => $rate,
                'payment_method' => $paymentMethod,
                'account_number' => $accountNumber,
                'account_details' => $accountDetails,
                'status' => PointWithdrawal::STATUS_PENDING,
            ]);

            $newBalance = $lockedCustomer->point_balance - $points;
            $lockedCustomer->update(['point_balance' => $newBalance]);

            CustomerPointTransaction::create([
                'customer_id' => $lockedCustomer->id,
                'withdrawal_id' => $withdrawal->id,
                'type' => 'withdrawn',
                'points' => -$points,
                'balance_after' => $newBalance,
                'description' => "পয়েন্ট উত্তোলন আবেদন (#{$withdrawal->public_id})",
            ]);

            return $withdrawal;
        });

        // Send SMTP notification email to admin
        $this->notifyAdminOfWithdrawal($withdrawal);

        return $withdrawal;
    }

    /**
     * Admin approves a withdrawal request after disbursing funds.
     */
    public function approveWithdrawal(
        PointWithdrawal $withdrawal,
        Admin $admin,
        ?string $trxId = null,
        ?string $adminNote = null
    ): PointWithdrawal {
        if (!$withdrawal->isPending()) {
            throw new Exception('শুধুমাত্র অপেক্ষমান (Pending) আবেদন অনুমোদন করা যাবে।');
        }

        return DB::transaction(function () use ($withdrawal, $admin, $trxId, $adminNote) {
            $withdrawal->update([
                'status' => PointWithdrawal::STATUS_APPROVED,
                'admin_trx_id' => $trxId,
                'admin_note' => $adminNote,
                'processed_by' => $admin->id,
                'processed_at' => now(),
            ]);

            return $withdrawal->fresh();
        });
    }

    /**
     * Admin rejects a withdrawal request and refunds points back to the customer.
     */
    public function rejectWithdrawal(
        PointWithdrawal $withdrawal,
        Admin $admin,
        string $reason
    ): PointWithdrawal {
        if (!$withdrawal->isPending()) {
            throw new Exception('শুধুমাত্র অপেক্ষমান (Pending) আবেদন বাতিল করা যাবে।');
        }

        return DB::transaction(function () use ($withdrawal, $admin, $reason) {
            /** @var Customer $customer */
            $customer = Customer::lockForUpdate()->find($withdrawal->customer_id);

            $refundPoints = (int) $withdrawal->points_requested;
            $newBalance = $customer->point_balance + $refundPoints;
            $customer->update(['point_balance' => $newBalance]);

            CustomerPointTransaction::create([
                'customer_id' => $customer->id,
                'withdrawal_id' => $withdrawal->id,
                'type' => 'refunded',
                'points' => $refundPoints,
                'balance_after' => $newBalance,
                'description' => "উত্তোলন বাতিল ও পয়েন্ট ফেরত: {$reason}",
            ]);

            $withdrawal->update([
                'status' => PointWithdrawal::STATUS_REJECTED,
                'admin_note' => $reason,
                'processed_by' => $admin->id,
                'processed_at' => now(),
            ]);

            return $withdrawal->fresh();
        });
    }

    /**
     * Transfer a guest order to a registered customer.
     */
    public function transferOrderToCustomer(Order $order, Customer $customer): bool
    {
        return DB::transaction(function () use ($order, $customer) {
            $order->update([
                'customer_id' => $customer->id,
            ]);

            // If order was already delivered and points not yet awarded, award them now!
            if ($order->status->value === 'delivered' && !$order->points_awarded) {
                $this->awardPointsForOrder($order);
            }

            return true;
        });
    }

    /**
     * Automatically link prior guest orders matching the customer's phone number.
     */
    public function autoLinkGuestOrdersByPhone(Customer $customer): int
    {
        if (!setting('points_auto_link_guest_orders', true) || blank($customer->phone)) {
            return 0;
        }

        $rawPhone = preg_replace('/[^0-9]/', '', (string) $customer->phone);
        if (strlen($rawPhone) < 10) {
            return 0;
        }

        // Standard 11 digit BD phone number (e.g. 01712345678)
        $normalizedPhone = substr($rawPhone, -11);

        $guestOrders = Order::query()
            ->whereNull('customer_id')
            ->where(function ($query) use ($rawPhone, $normalizedPhone) {
                $query->where('customer_phone', $rawPhone)
                    ->orWhere('customer_phone', $normalizedPhone)
                    ->orWhere('customer_phone', 'like', "%{$normalizedPhone}");
            })
            ->get();

        $linkedCount = 0;
        foreach ($guestOrders as $order) {
            $this->transferOrderToCustomer($order, $customer);
            $linkedCount++;
        }

        if ($linkedCount > 0) {
            Log::info("[PointService] Auto-linked {$linkedCount} guest order(s) to Customer #{$customer->id} ({$customer->phone}).");
        }

        return $linkedCount;
    }

    /**
     * Dispatch email notification to admin using SafeMailService.
     */
    protected function notifyAdminOfWithdrawal(PointWithdrawal $withdrawal): void
    {
        try {
            $adminEmail = trim((string) setting('points_admin_notify_email', ''));
            if (empty($adminEmail)) {
                $adminEmail = (string) (config('mail.from.address') ?: 'admin@granthobazar.com');
            }

            SafeMailService::send($adminEmail, new PointWithdrawalRequestedAdminMail($withdrawal));
        } catch (\Throwable $e) {
            Log::warning('[PointService] Failed to notify admin of point withdrawal: ' . $e->getMessage());
        }
    }
}

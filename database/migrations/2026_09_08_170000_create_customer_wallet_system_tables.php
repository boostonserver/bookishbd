<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Add wallet_balance to customers table
        if (Schema::hasTable('customers') && !Schema::hasColumn('customers', 'wallet_balance')) {
            Schema::table('customers', function (Blueprint $table) {
                $table->decimal('wallet_balance', 12, 2)->default(0.00)->after('point_balance');
            });
        }

        // 2. Create customer_wallet_transactions ledger table
        if (!Schema::hasTable('customer_wallet_transactions')) {
            Schema::create('customer_wallet_transactions', function (Blueprint $table) {
                $table->id();
                $table->foreignId('customer_id')->constrained('customers')->cascadeOnDelete();
                $table->string('type', 40)->comment('registration_bonus, order_payment, order_refund, withdrawal, manual_credit, manual_debit');
                $table->decimal('amount', 12, 2)->comment('Positive for credit, negative for debit');
                $table->decimal('balance_after', 12, 2)->default(0.00);
                $table->string('reference_id', 100)->nullable()->comment('order_number, withdrawal_id or payment reference');
                $table->string('description', 255);
                $table->timestamps();

                $table->index(['customer_id', 'created_at']);
                $table->index('type');
            });
        }

        // 3. Create customer_wallet_withdrawals table
        if (!Schema::hasTable('customer_wallet_withdrawals')) {
            Schema::create('customer_wallet_withdrawals', function (Blueprint $table) {
                $table->id();
                $table->string('public_id', 36)->unique();
                $table->foreignId('customer_id')->constrained('customers')->cascadeOnDelete();
                $table->decimal('amount', 12, 2);
                $table->string('payment_method', 50)->comment('bkash, nagad, rocket, bank');
                $table->string('account_number', 100);
                $table->text('account_details')->nullable();
                $table->string('status', 30)->default('pending')->comment('pending, approved, rejected');
                $table->string('admin_trx_id', 120)->nullable();
                $table->text('admin_note')->nullable();
                $table->unsignedBigInteger('processed_by')->nullable();
                $table->timestamp('processed_at')->nullable();
                $table->timestamps();

                $table->index(['customer_id', 'status']);
                $table->index('status');
            });
        }

        // 4. Add wallet_deduction to orders table
        if (Schema::hasTable('orders') && !Schema::hasColumn('orders', 'wallet_deduction')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->decimal('wallet_deduction', 12, 2)->default(0.00)->after('balance_due');
            });
        }

        // 5. Seed default settings for group = 'wallet'
        if (Schema::hasTable('settings')) {
            $now = now();
            $walletSettings = [
                [
                    'group' => 'wallet',
                    'key' => 'wallet_enabled',
                    'value' => '1',
                    'type' => 'boolean',
                    'properties' => json_encode([
                        'label' => 'Enable Wallet System (ওয়ালেট সিস্টেম সক্রিয়)',
                        'help' => 'গ্রাহকদের ওয়ালেট ব্যালেন্স সিস্টেম চালু বা বন্ধ রাখুন',
                        'input' => 'switch',
                    ]),
                    'is_public' => true,
                ],
                [
                    'group' => 'wallet',
                    'key' => 'registration_bonus_enabled',
                    'value' => '1',
                    'type' => 'boolean',
                    'properties' => json_encode([
                        'label' => 'New Account Registration Bonus (নতুন অ্যাকাউন্ট রেজিস্ট্রেশন বোনাস)',
                        'help' => 'নতুন কাস্টমার অ্যাকাউন্ট তৈরির সাথে সাথে স্বয়ংক্রিয়ভাবে বোনাস টাকা ক্রেডিট হবে',
                        'input' => 'switch',
                    ]),
                    'is_public' => true,
                ],
                [
                    'group' => 'wallet',
                    'key' => 'registration_bonus_amount',
                    'value' => '50.00',
                    'type' => 'decimal',
                    'properties' => json_encode([
                        'label' => 'Registration Bonus Amount (বোনাস টাকার পরিমাণ ৳)',
                        'help' => 'নতুন অ্যাকাউন্ট তৈরি করলে যে পরিমাণ ফিক্সড টাকা গ্রাহকের ওয়ালেটে জমা হবে (যেমন: ৫০.০০ ৳)',
                        'input' => 'number',
                        'min' => 0,
                        'step' => '0.01',
                        'suffix' => '৳',
                        'validation' => 'required|numeric|min:0',
                    ]),
                    'is_public' => true,
                ],
                [
                    'group' => 'wallet',
                    'key' => 'wallet_checkout_enabled',
                    'value' => '1',
                    'type' => 'boolean',
                    'properties' => json_encode([
                        'label' => 'Pay with Wallet at Checkout (চেকআউটে ওয়ালেট দিয়ে বিল পরিশোধ)',
                        'help' => 'সক্রিয় থাকলে গ্রাহক চেকআউটে বই কেনার সময় তার ওয়ালেট ব্যালেন্স ব্যবহার করতে পারবে',
                        'input' => 'switch',
                    ]),
                    'is_public' => true,
                ],
                [
                    'group' => 'wallet',
                    'key' => 'wallet_min_withdrawal',
                    'value' => '100.00',
                    'type' => 'decimal',
                    'properties' => json_encode([
                        'label' => 'Minimum Wallet Withdrawal (সর্বনিম্ন ওয়ালেট উত্তোলন ৳)',
                        'help' => 'ওয়ালেট ব্যালেন্স থেকে সর্বনিম্ন কত টাকা বিকাশ/নগদে উত্তোলনের আবেদন করা যাবে',
                        'input' => 'number',
                        'min' => 1,
                        'step' => '0.01',
                        'suffix' => '৳',
                        'validation' => 'required|numeric|min:1',
                    ]),
                    'is_public' => true,
                ],
            ];

            foreach ($walletSettings as $setting) {
                $exists = DB::table('settings')->where('key', $setting['key'])->exists();
                if (!$exists) {
                    DB::table('settings')->insert(array_merge($setting, [
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]));
                }
            }

            Cache::forget('application_settings:v1');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customer_wallet_withdrawals');
        Schema::dropIfExists('customer_wallet_transactions');

        if (Schema::hasTable('orders') && Schema::hasColumn('orders', 'wallet_deduction')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->dropColumn('wallet_deduction');
            });
        }

        if (Schema::hasTable('customers') && Schema::hasColumn('customers', 'wallet_balance')) {
            Schema::table('customers', function (Blueprint $table) {
                $table->dropColumn('wallet_balance');
            });
        }

        if (Schema::hasTable('settings')) {
            DB::table('settings')->where('group', 'wallet')->delete();
            Cache::forget('application_settings:v1');
        }
    }
};

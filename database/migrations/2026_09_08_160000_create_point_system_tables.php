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
        // 1. Add point_balance to customers table
        if (Schema::hasTable('customers') && !Schema::hasColumn('customers', 'point_balance')) {
            Schema::table('customers', function (Blueprint $table) {
                $table->unsignedInteger('point_balance')->default(0)->after('photo');
            });
        }

        // 2. Add point tracking columns to orders table
        if (Schema::hasTable('orders')) {
            Schema::table('orders', function (Blueprint $table) {
                if (!Schema::hasColumn('orders', 'points_awarded')) {
                    $table->boolean('points_awarded')->default(false)->after('balance_due');
                }
                if (!Schema::hasColumn('orders', 'points_amount')) {
                    $table->unsignedInteger('points_amount')->default(0)->after('points_awarded');
                }
            });
        }

        // 3. Create point_withdrawals table
        if (!Schema::hasTable('point_withdrawals')) {
            Schema::create('point_withdrawals', function (Blueprint $table) {
                $table->id();
                $table->string('public_id', 36)->unique();
                $table->foreignId('customer_id')->constrained('customers')->cascadeOnDelete();
                $table->unsignedInteger('points_requested');
                $table->decimal('amount_bdt', 10, 2);
                $table->decimal('conversion_rate', 8, 4)->comment('BDT per point or rate used');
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

        // 4. Create customer_point_transactions table
        if (!Schema::hasTable('customer_point_transactions')) {
            Schema::create('customer_point_transactions', function (Blueprint $table) {
                $table->id();
                $table->foreignId('customer_id')->constrained('customers')->cascadeOnDelete();
                $table->foreignId('order_id')->nullable()->constrained('orders')->nullOnDelete();
                $table->foreignId('withdrawal_id')->nullable()->constrained('point_withdrawals')->nullOnDelete();
                $table->string('type', 40)->comment('earned_order, withdrawn, refunded, transferred, manual_adjustment');
                $table->integer('points')->comment('Positive for credit, negative for debit');
                $table->integer('balance_after')->default(0);
                $table->string('description', 255);
                $table->timestamps();

                $table->index(['customer_id', 'created_at']);
                $table->index('type');
            });
        }

        // 5. Seed default settings for group = 'points'
        $now = now();
        $pointSettings = [
            [
                'group' => 'points',
                'key' => 'points_enabled',
                'value' => '1',
                'type' => 'boolean',
                'properties' => json_encode(['label' => 'Enable Point System (পয়েন্ট সিস্টেম চালু)', 'help' => 'Enable or disable customer reward points']),
                'is_public' => true,
            ],
            [
                'group' => 'points',
                'key' => 'points_per_100_taka',
                'value' => '100',
                'type' => 'integer',
                'properties' => json_encode(['label' => 'Points Per 100 Taka (প্রতি ১০০ টাকায় পয়েন্ট)', 'help' => 'e.g. 100 means 100 points for every 100 TK spent']),
                'is_public' => true,
            ],
            [
                'group' => 'points',
                'key' => 'taka_per_100_points',
                'value' => '10.00',
                'type' => 'decimal',
                'properties' => json_encode(['label' => 'Taka Per 100 Points (প্রতি ১০০ পয়েন্টে টাকা)', 'help' => 'e.g. 10 means 100 points = 10 TK cash value']),
                'is_public' => true,
            ],
            [
                'group' => 'points',
                'key' => 'points_min_withdrawal',
                'value' => '100',
                'type' => 'integer',
                'properties' => json_encode(['label' => 'Minimum Withdrawal Points (সর্বনিম্ন উত্তোলন পয়েন্ট)', 'help' => 'Minimum points needed to request a withdrawal']),
                'is_public' => true,
            ],
            [
                'group' => 'points',
                'key' => 'points_credit_status',
                'value' => 'delivered',
                'type' => 'string',
                'properties' => json_encode(['label' => 'Order Status for Point Credit (পয়েন্ট জমা হওয়ার স্ট্যাটাস)', 'help' => 'delivered or confirmed']),
                'is_public' => false,
            ],
            [
                'group' => 'points',
                'key' => 'points_auto_link_guest_orders',
                'value' => '1',
                'type' => 'boolean',
                'properties' => json_encode(['label' => 'Auto-link Guest Orders by Phone (ফোন নম্বর দিয়ে অটো লিংক)', 'help' => 'Link prior guest orders when customer registers with the same phone']),
                'is_public' => false,
            ],
            [
                'group' => 'points',
                'key' => 'points_admin_notify_email',
                'value' => '',
                'type' => 'string',
                'properties' => json_encode(['label' => 'Admin Notification Email for Withdrawals', 'help' => 'Leave empty to use system default admin email']),
                'is_public' => false,
            ],
        ];

        foreach ($pointSettings as $setting) {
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

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customer_point_transactions');
        Schema::dropIfExists('point_withdrawals');

        if (Schema::hasTable('orders')) {
            Schema::table('orders', function (Blueprint $table) {
                if (Schema::hasColumn('orders', 'points_amount')) {
                    $table->dropColumn('points_amount');
                }
                if (Schema::hasColumn('orders', 'points_awarded')) {
                    $table->dropColumn('points_awarded');
                }
            });
        }

        if (Schema::hasTable('customers') && Schema::hasColumn('customers', 'point_balance')) {
            Schema::table('customers', function (Blueprint $table) {
                $table->dropColumn('point_balance');
            });
        }

        DB::table('settings')->where('group', 'points')->delete();
        Cache::forget('application_settings:v1');
    }
};

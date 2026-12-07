<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pre_order_configurations', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('product_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('status', 24)->default('draft');
            $table->timestampTz('starts_at')->nullable();
            $table->timestampTz('ends_at')->nullable();
            $table->timestampTz('expected_release_at')->nullable();
            $table->unsignedInteger('maximum_quantity')->nullable();
            $table->unsignedInteger('allocated_quantity')->default(0);
            $table->unsignedInteger('customer_purchase_limit')->nullable();
            $table->string('payment_rule', 32)->default('delivery_only');
            $table->decimal('fixed_advance_amount', 15, 2)->nullable();
            $table->decimal('advance_percentage', 5, 2)->nullable();
            $table->decimal('required_delivery_charge', 15, 2)->nullable();
            $table->boolean('allow_customer_cancellation')->default(true);
            $table->timestampTz('cancellation_until')->nullable();
            $table->decimal('cancellation_fee_percentage', 5, 2)->default(0);
            $table->text('customer_message')->nullable();
            $table->unsignedInteger('version')->default(1);
            $table->timestampsTz();

            $table->index(['status', 'starts_at', 'ends_at'], 'preorders_status_window_idx');
            $table->index(['expected_release_at', 'status'], 'preorders_release_status_idx');
        });

        Schema::create('delivery_rates', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 120);
            $table->string('district', 120)->nullable();
            $table->decimal('charge', 15, 2);
            $table->decimal('free_shipping_threshold', 15, 2)->nullable();
            $table->unsignedSmallInteger('priority')->default(100);
            $table->boolean('is_default')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestampsTz();

            $table->index(['is_active', 'priority', 'id'], 'delivery_rates_active_priority_idx');
            $table->index(['district', 'is_active', 'priority'], 'delivery_rates_district_idx');
        });

        Schema::table('orders', function (Blueprint $table): void {
            $table->string('order_kind', 24)->default('regular')->after('source')->index();
            $table->boolean('contains_combo')->default(false)->after('order_kind')->index();
            $table->boolean('contains_preorder')->default(false)->after('contains_combo')->index();
            $table->decimal('amount_due_now', 15, 2)->default(0)->after('grand_total');
            $table->decimal('balance_due', 15, 2)->default(0)->after('amount_due_now');
            $table->string('preorder_fulfillment_status', 24)->nullable()->after('fulfillment_status')->index();
        });

        Schema::table('order_items', function (Blueprint $table): void {
            $table->string('line_type', 24)->default('regular')->after('product_type')->index();
            $table->foreignId('offer_id')->nullable()->after('line_type')->constrained('offers')->nullOnDelete();
            $table->foreignId('pre_order_configuration_id')->nullable()->after('offer_id')->constrained()->nullOnDelete();
            $table->decimal('required_payment_amount', 15, 2)->default(0)->after('line_total');
            $table->decimal('balance_due', 15, 2)->default(0)->after('required_payment_amount');
            $table->timestampTz('fulfillment_not_before')->nullable()->after('balance_due');

            $table->index(['pre_order_configuration_id', 'order_id'], 'order_items_preorder_order_idx');
            $table->index(['offer_id', 'order_id'], 'order_items_offer_order_idx');
        });
    }

    public function down(): void
    {
        Schema::table('order_items', function (Blueprint $table): void {
            $table->dropForeign(['pre_order_configuration_id']);
            $table->dropForeign(['offer_id']);
            $table->dropIndex('order_items_preorder_order_idx');
            $table->dropIndex('order_items_offer_order_idx');
            $table->dropColumn([
                'line_type',
                'offer_id',
                'pre_order_configuration_id',
                'required_payment_amount',
                'balance_due',
                'fulfillment_not_before',
            ]);
        });

        Schema::table('orders', function (Blueprint $table): void {
            $table->dropColumn([
                'order_kind',
                'contains_combo',
                'contains_preorder',
                'amount_due_now',
                'balance_due',
                'preorder_fulfillment_status',
            ]);
        });

        Schema::dropIfExists('delivery_rates');
        Schema::dropIfExists('pre_order_configurations');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table): void {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->string('order_number', 32)->unique();
            $table->string('idempotency_key', 64)->unique();
            $table->char('request_fingerprint', 64);
            $table->string('access_token', 64)->unique();
            $table->foreignId('customer_id')->nullable()->constrained()->nullOnDelete();

            $table->string('status', 24)->default('pending');
            $table->string('payment_status', 24)->default('unpaid');
            $table->string('fulfillment_status', 24)->default('unfulfilled');
            $table->string('source', 20)->default('web');

            $table->string('currency', 3)->default('BDT');
            $table->decimal('subtotal', 15, 2)->default(0);
            $table->decimal('discount_total', 15, 2)->default(0);
            $table->decimal('shipping_total', 15, 2)->default(0);
            $table->decimal('tax_total', 15, 2)->default(0);
            $table->decimal('grand_total', 15, 2)->default(0);
            $table->unsignedInteger('item_count')->default(0);

            $table->string('customer_name', 150);
            $table->string('customer_email', 190)->nullable();
            $table->string('customer_phone', 32);

            $table->string('shipping_address_line_1', 255);
            $table->string('shipping_address_line_2', 255)->nullable();
            $table->string('shipping_area', 120);
            $table->string('shipping_district', 120);
            $table->string('shipping_postcode', 20)->nullable();
            $table->string('shipping_country', 2)->default('BD');
            $table->string('shipping_method', 50)->default('standard');

            $table->string('payment_method', 30);
            $table->string('coupon_code', 64)->nullable();
            $table->string('courier_name', 100)->nullable();
            $table->string('tracking_code', 100)->nullable();
            $table->text('customer_note')->nullable();
            $table->text('admin_note')->nullable();

            $table->ipAddress('ip_address')->nullable();
            $table->string('user_agent', 500)->nullable();
            $table->json('metadata')->nullable();

            $table->timestampTz('placed_at')->nullable();
            $table->timestampTz('confirmed_at')->nullable();
            $table->timestampTz('shipped_at')->nullable();
            $table->timestampTz('delivered_at')->nullable();
            $table->timestampTz('cancelled_at')->nullable();
            $table->timestampTz('inventory_released_at')->nullable();
            $table->unsignedInteger('version')->default(1);
            $table->timestampsTz();

            $table->index(['placed_at', 'id'], 'orders_placed_idx');
            $table->index(['status', 'placed_at', 'id'], 'orders_status_placed_idx');
            $table->index(['payment_status', 'placed_at', 'id'], 'orders_payment_placed_idx');
            $table->index(['fulfillment_status', 'placed_at', 'id'], 'orders_fulfillment_placed_idx');
            $table->index(['customer_id', 'placed_at', 'id'], 'orders_user_placed_idx');
            $table->index(['customer_phone', 'placed_at', 'id'], 'orders_phone_placed_idx');
            $table->index(['customer_email'], 'orders_customer_email_idx');
            $table->index(['payment_method', 'placed_at', 'id'], 'orders_method_placed_idx');
            $table->index(['tracking_code'], 'orders_tracking_code_idx');
        });


        Schema::create('order_items', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $table->ulid('product_public_id')->nullable();
            $table->string('sku', 64);
            $table->string('name', 180);
            $table->string('product_type', 20)->default('simple');
            $table->decimal('unit_price', 15, 2);
            $table->decimal('compare_at_price', 15, 2)->nullable();
            $table->decimal('cost_price', 15, 2)->nullable();
            $table->unsignedInteger('quantity');
            $table->decimal('discount_total', 15, 2)->default(0);
            $table->decimal('tax_total', 15, 2)->default(0);
            $table->decimal('line_total', 15, 2);
            $table->boolean('track_inventory')->default(true);
            $table->boolean('allow_backorder')->default(false);
            $table->unsignedInteger('weight_grams')->nullable();
            $table->json('product_snapshot')->nullable();
            $table->timestampsTz();

            $table->index(['order_id', 'id'], 'order_items_order_idx');
            $table->index(['product_id', 'created_at', 'id'], 'order_items_product_created_idx');
            $table->index(['sku', 'created_at', 'id'], 'order_items_sku_created_idx');
        });


        Schema::create('order_status_histories', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->string('from_status', 24)->nullable();
            $table->string('to_status', 24);
            $table->nullableMorphs('actor');
            $table->string('note', 500)->nullable();
            $table->boolean('is_customer_visible')->default(true);
            $table->json('metadata')->nullable();
            $table->timestampTz('created_at')->useCurrent();

            $table->index(['order_id', 'created_at', 'id'], 'order_history_order_created_idx');
            $table->index(['to_status', 'created_at', 'id'], 'order_history_status_created_idx');
        });


        Schema::create('order_payments', function (Blueprint $table): void {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->string('provider', 40);
            $table->string('method', 30);
            $table->string('status', 24)->default('pending');
            $table->string('currency', 3)->default('BDT');
            $table->decimal('amount', 15, 2);
            $table->string('provider_transaction_id', 120)->nullable();
            $table->string('provider_reference', 120)->nullable();
            $table->longText('provider_payload')->nullable();
            $table->timestampTz('authorized_at')->nullable();
            $table->timestampTz('paid_at')->nullable();
            $table->timestampTz('failed_at')->nullable();
            $table->timestampTz('refunded_at')->nullable();
            $table->timestampsTz();

            $table->index(['order_id', 'created_at', 'id'], 'order_payments_order_created_idx');
            $table->index(['status', 'created_at', 'id'], 'order_payments_status_created_idx');
            $table->unique(['provider', 'provider_transaction_id'], 'order_payments_provider_tx_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_payments');
        Schema::dropIfExists('order_status_histories');
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
    }
};

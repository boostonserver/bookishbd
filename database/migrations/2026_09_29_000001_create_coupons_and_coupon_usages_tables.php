<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('coupons', function (Blueprint $table): void {
            $table->id();
            $table->string('code', 64)->unique();
            $table->string('name', 191)->nullable();
            $table->text('description')->nullable();
            $table->string('type', 32)->default('percentage'); // percentage, fixed_cart, free_shipping
            $table->decimal('amount', 12, 2)->default(0.00);
            $table->decimal('max_discount_amount', 12, 2)->nullable();
            $table->decimal('min_spend', 12, 2)->nullable();
            $table->decimal('max_spend', 12, 2)->nullable();

            // Dynamic Stacking Controls (Default OFF per client specification)
            $table->boolean('exclude_sale_items')->default(false);
            $table->boolean('allow_on_combos')->default(false);
            $table->boolean('allow_on_preorders')->default(false);
            $table->boolean('individual_use_only')->default(false);

            // Targeting
            $table->string('target_type', 32)->default('all'); // all, category, product, customer
            $table->json('target_ids')->nullable(); // category IDs, product IDs, or customer IDs
            $table->json('customer_emails')->nullable();
            $table->json('customer_phones')->nullable();

            // Limits & Expiry
            $table->unsignedInteger('usage_limit_total')->nullable();
            $table->unsignedInteger('usage_limit_per_user')->nullable()->default(1);
            $table->unsignedInteger('total_used')->default(0);
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->boolean('is_active')->default(true);

            $table->foreignId('created_by')->nullable()->constrained('admins')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['code', 'is_active']);
            $table->index(['starts_at', 'expires_at']);
        });

        Schema::create('coupon_usages', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('coupon_id')->constrained('coupons')->cascadeOnDelete();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->foreignId('customer_id')->nullable()->constrained('customers')->nullOnDelete();
            $table->string('customer_email', 191)->nullable();
            $table->string('customer_phone', 50)->nullable();
            $table->decimal('discount_amount', 12, 2)->default(0.00);
            $table->timestamp('created_at')->nullable()->useCurrent();

            $table->index(['coupon_id', 'customer_id']);
            $table->index(['coupon_id', 'customer_email']);
            $table->index(['coupon_id', 'customer_phone']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('coupon_usages');
        Schema::dropIfExists('coupons');
    }
};

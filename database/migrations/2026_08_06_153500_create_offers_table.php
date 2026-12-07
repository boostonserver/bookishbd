<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('offers', function (Blueprint $table): void {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->string('name', 180);
            $table->string('slug', 200)->unique();
            $table->string('kind', 32)->index();
            $table->string('status', 20)->default('draft')->index();
            $table->string('discount_method', 24);
            $table->decimal('discount_value', 15, 4);
            $table->string('currency', 3)->default('BDT');
            $table->decimal('minimum_subtotal', 15, 2)->nullable();
            $table->unsignedInteger('minimum_quantity')->default(1);
            $table->decimal('maximum_discount', 15, 2)->nullable();
            $table->boolean('applies_to_sale_products')->default(false);
            $table->string('badge_text', 80)->nullable();
            $table->text('description')->nullable();
            $table->unsignedInteger('priority')->default(0)->index();
            $table->boolean('is_featured')->default(false)->index();
            $table->unsignedBigInteger('usage_limit')->nullable();
            $table->unsignedBigInteger('per_customer_limit')->nullable();
            $table->unsignedBigInteger('redemption_count')->default(0);
            $table->timestampTz('starts_at')->nullable()->index();
            $table->timestampTz('ends_at')->nullable()->index();
            $table->unsignedInteger('version')->default(1);
            $table->timestampsTz();
            $table->softDeletesTz();

            $table->index(
                ['kind', 'status', 'starts_at', 'ends_at'],
                'offers_availability_idx'
            );
            $table->index(
                ['status', 'is_featured', 'priority', 'id'],
                'offers_featured_priority_idx'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('offers');
    }
};

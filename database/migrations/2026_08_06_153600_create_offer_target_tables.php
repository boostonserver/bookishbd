<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('offer_product', function (Blueprint $table): void {
            $table->foreignId('offer_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->timestampsTz();

            $table->primary(['offer_id', 'product_id']);
            $table->index(['product_id', 'offer_id'], 'offer_product_product_idx');
        });

        Schema::create('category_offer', function (Blueprint $table): void {
            $table->foreignId('offer_id')->constrained()->cascadeOnDelete();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->timestampsTz();

            $table->primary(['offer_id', 'category_id']);
            $table->index(['category_id', 'offer_id'], 'category_offer_category_idx');
        });

        Schema::create('offer_combo_items', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('offer_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->constrained()->restrictOnDelete();
            $table->unsignedInteger('quantity')->default(1);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestampsTz();

            $table->unique(['offer_id', 'product_id']);
            $table->index(
                ['offer_id', 'sort_order', 'id'],
                'offer_combo_items_listing_idx'
            );
            $table->index(['product_id', 'offer_id'], 'offer_combo_items_product_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('offer_combo_items');
        Schema::dropIfExists('category_offer');
        Schema::dropIfExists('offer_product');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table): void {
            $table->id();
            $table->ulid('public_id')->nullable()->unique();
            $table->string('name', 180)->index();
            $table->string('slug', 200)->unique();
            $table->string('sku', 64)->unique();
            $table->string('type', 20)->default('simple')->index();
            $table->string('status', 20)->default('draft')->index();
            $table->string('currency', 3)->default('BDT');
            $table->decimal('price', 15, 2)->default(0);
            $table->decimal('compare_at_price', 15, 2)->nullable();
            $table->decimal('cost_price', 15, 2)->nullable();
            $table->string('short_description', 500)->nullable();
            $table->longText('description')->nullable();
            $table->boolean('track_inventory')->default(true);
            $table->bigInteger('stock_quantity')->default(0);
            $table->unsignedInteger('low_stock_threshold')->default(5);
            $table->boolean('allow_backorder')->default(false);
            $table->unsignedInteger('weight_grams')->nullable();
            $table->boolean('is_featured')->default(false)->index();
            $table->unsignedInteger('sort_order')->default(0);
            $table->string('meta_title', 180)->nullable();
            $table->string('meta_description', 320)->nullable();
            $table->timestampTz('published_at')->nullable()->index();
            $table->unsignedInteger('version')->default(1);
            $table->timestampsTz();
            $table->softDeletesTz();

            $table->index(['status', 'published_at', 'id'], 'products_catalog_visibility_idx');
            $table->index(['type', 'status', 'id'], 'products_type_status_idx');
            $table->index(
                ['track_inventory', 'stock_quantity', 'allow_backorder'],
                'products_inventory_filter_idx'
            );
            $table->index(['is_featured', 'sort_order', 'id'], 'products_featured_sort_idx');
        });


        Schema::create('product_images', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->string('disk', 32)->default('public');
            $table->string('path', 512);
            $table->string('original_name', 255)->nullable();
            $table->string('mime_type', 100)->nullable();
            $table->unsignedBigInteger('size_bytes')->nullable();
            $table->string('alt_text', 180)->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_primary')->default(false);
            $table->timestampsTz();

            $table->unique(['product_id', 'path']);
            $table->index(
                ['product_id', 'is_primary', 'sort_order', 'id'],
                'product_images_listing_idx'
            );
        });


        Schema::create('product_metrics', function (Blueprint $table) {
            $table->id();

            $table->foreignId('product_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->unsignedBigInteger('views')->default(0);
            $table->unsignedBigInteger('cart_adds')->default(0);
            $table->unsignedBigInteger('wishlist_adds')->default(0);
            $table->unsignedBigInteger('orders')->default(0);
            $table->unsignedBigInteger('sold_quantity')->default(0);

            $table->decimal('rating_average', 3, 2)
                ->default(0);

            $table->unsignedInteger('rating_count')
                ->default(0);

            // calculated popularity score
            $table->decimal('popularity_score', 10, 2)
                ->default(0)
                ->index();

            $table->timestampsTz();

            $table->unique('product_id');
        });

    }

    public function down(): void
    {
        Schema::dropIfExists('product_metrics');
        Schema::dropIfExists('product_images');
        Schema::dropIfExists('products');
    }
};

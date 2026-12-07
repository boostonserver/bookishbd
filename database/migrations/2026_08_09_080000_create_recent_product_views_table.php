<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('recent_product_views', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('customer_id')
                ->constrained('customers')
                ->cascadeOnDelete();
            $table->foreignId('product_id')
                ->constrained('products')
                ->cascadeOnDelete();
            $table->timestampTz('last_viewed_at');
            $table->timestampsTz();

            // Required by Laravel/MySQL upsert conflict detection and prevents duplicates.
            $table->unique(
                ['customer_id', 'product_id'],
                'recent_product_views_customer_product_unique'
            );

            // Homepage lookup: one customer's newest views first.
            $table->index(
                ['customer_id', 'last_viewed_at'],
                'recent_product_views_customer_recent_idx'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recent_product_views');
    }
};

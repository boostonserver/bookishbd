<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inventory_movements', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('product_id')->constrained()->restrictOnDelete();
            $table->foreignId('order_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('order_item_id')->nullable()->constrained()->nullOnDelete();
            $table->string('type', 32);
            $table->bigInteger('quantity_delta');
            $table->bigInteger('quantity_before');
            $table->bigInteger('quantity_after');
            $table->string('reference', 100)->nullable();
            $table->json('metadata')->nullable();
            $table->timestampTz('created_at')->useCurrent();

            $table->index(['product_id', 'created_at', 'id'], 'inventory_product_created_idx');
            $table->index(['order_id', 'created_at', 'id'], 'inventory_order_created_idx');
            $table->index(['type', 'created_at', 'id'], 'inventory_type_created_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventory_movements');
    }
};

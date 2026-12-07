<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable('editor_book')) {
            Schema::create('editor_book', function (Blueprint $table) {
                $table->foreignId('editor_id')
                    ->constrained('authors')
                    ->cascadeOnDelete();
                $table->foreignId('product_id')
                    ->constrained('products')
                    ->cascadeOnDelete();
                $table->unsignedSmallInteger('position')->default(1);

                $table->primary(['editor_id', 'product_id']);
                $table->index(['product_id', 'position']);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('editor_book');
    }
};

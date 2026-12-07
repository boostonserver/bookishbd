<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('authors', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('name_bn')->nullable();
            $table->string('slug')->unique();
            $table->text('bio')->nullable();
            $table->text('bio_bn')->nullable();
            $table->string('photo')->nullable();
            $table->string('website', 2048)->nullable();
            $table->date('birth_date')->nullable();
            $table->date('death_date')->nullable();
            $table->char('country_code', 2)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['is_active', 'name']);
            $table->index('name_bn');
        });

        Schema::create('author_follows', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')
                ->constrained('customers')
                ->cascadeOnDelete();
            $table->foreignId('author_id')
                ->constrained('authors')
                ->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['customer_id', 'author_id']);
            $table->index(['author_id', 'created_at']);
            $table->index(['customer_id', 'created_at']);
        });

        Schema::create('author_book', function (Blueprint $table) {
            $table->foreignId('author_id')
                ->constrained('authors')
                ->cascadeOnDelete();
            $table->foreignId('product_id')
                ->constrained('products')
                ->cascadeOnDelete();
            $table->unsignedSmallInteger('position')->default(1);

            $table->primary(['author_id', 'product_id']);
            $table->index(['product_id', 'position']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('author_book');
        Schema::dropIfExists('author_follows');
        Schema::dropIfExists('authors');
    }
};

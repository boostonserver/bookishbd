<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('sliders', function (Blueprint $table) {

            $table->id();

            $table->string('badge', 120)->nullable();
            $table->string('title', 255)->nullable();
            $table->text('subtitle')->nullable();

            $table->string('button_text', 100)->nullable();
            $table->string('button_url', 2048)->nullable();
            $table->boolean('open_in_new_tab')->default(false);

            $table->string('image', 2048);
            $table->string('image_alt', 255)->nullable();

            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);

            $table->timestamp('starts_at')->nullable();
            $table->timestamp('ends_at')->nullable();

            $table->timestamps();

            $table->index(['is_active', 'sort_order']);
            $table->index(['starts_at', 'ends_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sliders');
    }
};

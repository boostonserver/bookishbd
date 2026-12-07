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
        Schema::create('settings', function (Blueprint $table) {
            $table->bigIncrements('id');

            // branding, general, checkout, notification, etc.
            $table->string('group', 50)->default('general');

            $table->string('key', 120)->index();
            $table->text('value')->nullable();

            // string, integer, float, boolean, json, file
            $table->string('type', 20)->default('string');

            // Additional admin UI information or metadata
            $table->json('properties')->nullable();

            // Whether this value may be exposed through a public API
            $table->boolean('is_public')->default(false);

            $table->timestamps();
            $table->softDeletes();

            $table->index(['key', 'group']);
            $table->unique(['group', 'key']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};

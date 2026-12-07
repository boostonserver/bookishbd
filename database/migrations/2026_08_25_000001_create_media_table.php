<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('media', function (Blueprint $table): void {
            $table->id();
            $table->string('disk', 32)->default('public');
            $table->string('path', 512)->unique();
            $table->string('file_name', 255);
            $table->string('original_name', 255)->nullable();
            $table->string('mime_type', 100)->nullable();
            $table->unsignedBigInteger('size_bytes')->nullable();
            $table->unsignedInteger('width')->nullable();
            $table->unsignedInteger('height')->nullable();
            $table->string('title', 255)->nullable();
            $table->string('alt_text', 255)->nullable();
            $table->text('caption')->nullable();
            $table->text('description')->nullable();
            $table->timestampsTz();

            $table->index(['mime_type', 'created_at'], 'media_mime_created_idx');
            $table->index(['created_at', 'id'], 'media_created_listing_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('media');
    }
};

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
        if (Schema::hasTable('translator_book')) {
            Schema::table('translator_book', function (Blueprint $table) {
                try {
                    $table->dropForeign(['translator_id']);
                } catch (\Throwable $e) {
                }
            });

            \Illuminate\Support\Facades\DB::table('translator_book')
                ->whereNotIn('translator_id', \Illuminate\Support\Facades\DB::table('authors')->pluck('id'))
                ->delete();

            Schema::table('translator_book', function (Blueprint $table) {
                $table->foreign('translator_id')
                    ->references('id')
                    ->on('authors')
                    ->cascadeOnDelete();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('translator_book') && Schema::hasTable('translators')) {
            Schema::table('translator_book', function (Blueprint $table) {
                try {
                    $table->dropForeign(['translator_id']);
                    $table->foreign('translator_id')
                        ->references('id')
                        ->on('translators')
                        ->cascadeOnDelete();
                } catch (\Throwable $e) {
                }
            });
        }
    }
};

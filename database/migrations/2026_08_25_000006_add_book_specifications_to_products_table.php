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
        Schema::table('products', function (Blueprint $table): void {
            $table->string('edition', 120)->nullable()->after('publisher_id');
            $table->string('isbn', 64)->nullable()->index()->after('edition');
            $table->unsignedInteger('number_of_pages')->nullable()->after('isbn');
            $table->string('language', 64)->nullable()->default('বাংলা')->after('number_of_pages');
            $table->string('country', 64)->nullable()->default('বাংলাদেশ')->after('language');
            $table->text('notice')->nullable()->after('country');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table): void {
            $table->dropIndex(['isbn']);
            $table->dropColumn([
                'edition',
                'isbn',
                'number_of_pages',
                'language',
                'country',
                'notice',
            ]);
        });
    }
};

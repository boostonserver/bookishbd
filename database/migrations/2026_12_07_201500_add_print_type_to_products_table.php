<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('products', 'print_type')) {
            Schema::table('products', function (Blueprint $table): void {
                $table->string('print_type', 32)->nullable()->after('binding')->index();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('products', 'print_type')) {
            Schema::table('products', function (Blueprint $table): void {
                $table->dropIndex(['print_type']);
                $table->dropColumn('print_type');
            });
        }
    }
};

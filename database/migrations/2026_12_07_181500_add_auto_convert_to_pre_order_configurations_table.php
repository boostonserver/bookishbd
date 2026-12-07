<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pre_order_configurations', function (Blueprint $table): void {
            $table->boolean('auto_convert_to_regular')
                ->default(true)
                ->after('customer_message');
        });
    }

    public function down(): void
    {
        Schema::table('pre_order_configurations', function (Blueprint $table): void {
            $table->dropColumn('auto_convert_to_regular');
        });
    }
};

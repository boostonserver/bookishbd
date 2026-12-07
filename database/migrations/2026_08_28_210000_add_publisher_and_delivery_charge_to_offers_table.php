<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('offers', function (Blueprint $table): void {
            $table->foreignId('publisher_id')->nullable()->after('kind')->constrained('publishers')->nullOnDelete();
            $table->decimal('custom_delivery_charge', 10, 2)->nullable()->after('applies_to_sale_products');
        });
    }

    public function down(): void
    {
        Schema::table('offers', function (Blueprint $table): void {
            $table->dropForeign(['publisher_id']);
            $table->dropColumn(['publisher_id', 'custom_delivery_charge']);
        });
    }
};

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
            $table->decimal('delivery_charge_inside_dhaka', 10, 2)->nullable()->after('custom_delivery_charge');
            $table->decimal('delivery_charge_sub_area', 10, 2)->nullable()->after('delivery_charge_inside_dhaka');
            $table->decimal('delivery_charge_outside_dhaka', 10, 2)->nullable()->after('delivery_charge_sub_area');
            $table->decimal('delivery_charge_sundarban', 10, 2)->nullable()->after('delivery_charge_outside_dhaka');
        });
    }

    public function down(): void
    {
        Schema::table('offers', function (Blueprint $table): void {
            $table->dropColumn([
                'delivery_charge_inside_dhaka',
                'delivery_charge_sub_area',
                'delivery_charge_outside_dhaka',
                'delivery_charge_sundarban',
            ]);
        });
    }
};
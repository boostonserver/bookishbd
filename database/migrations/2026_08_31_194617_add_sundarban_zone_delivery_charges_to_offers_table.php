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
        Schema::table('offers', function (Blueprint $table) {
            $table->decimal('delivery_charge_sundarban_inside_dhaka', 10, 2)->nullable()->after('delivery_charge_sundarban');
            $table->decimal('delivery_charge_sundarban_sub_area', 10, 2)->nullable()->after('delivery_charge_sundarban_inside_dhaka');
            $table->decimal('delivery_charge_sundarban_outside_dhaka', 10, 2)->nullable()->after('delivery_charge_sundarban_sub_area');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('offers', function (Blueprint $table) {
            $table->dropColumn([
                'delivery_charge_sundarban_inside_dhaka',
                'delivery_charge_sundarban_sub_area',
                'delivery_charge_sundarban_outside_dhaka',
            ]);
        });
    }
};

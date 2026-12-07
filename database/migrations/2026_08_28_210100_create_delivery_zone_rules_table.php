<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('delivery_zone_rules', function (Blueprint $table): void {
            $table->id();
            $table->string('zone_code', 32);
            $table->string('zone_name', 120);
            $table->string('shipping_method', 32);
            $table->string('method_name', 120);
            $table->unsignedInteger('base_weight_grams')->default(1000);
            $table->decimal('base_charge', 10, 2);
            $table->decimal('incremental_charge_per_kg', 10, 2);
            $table->json('sub_areas')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestampsTz();

            $table->unique(['zone_code', 'shipping_method'], 'zone_method_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('delivery_zone_rules');
    }
};

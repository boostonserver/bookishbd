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
        Schema::table('publishers', function (Blueprint $table) {
            if (!Schema::hasColumn('publishers', 'phone')) {
                $table->string('phone', 50)->nullable()->after('email');
            }
            if (!Schema::hasColumn('publishers', 'photo')) {
                $table->string('photo', 2048)->nullable()->after('phone');
            }
            if (!Schema::hasColumn('publishers', 'address')) {
                $table->text('address')->nullable()->after('photo');
            }
            if (!Schema::hasColumn('publishers', 'website')) {
                $table->string('website', 2048)->nullable()->after('address');
            }
            if (!Schema::hasColumn('publishers', 'description')) {
                $table->text('description')->nullable()->after('website');
            }
            if (!Schema::hasColumn('publishers', 'description_bn')) {
                $table->text('description_bn')->nullable()->after('description');
            }
            if (!Schema::hasColumn('publishers', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('description_bn');
            }
            if (!Schema::hasColumn('publishers', 'is_verified')) {
                $table->boolean('is_verified')->default(false)->after('is_active');
            }
        });

        Schema::table('customers', function (Blueprint $table) {
            if (!Schema::hasColumn('customers', 'phone')) {
                $table->string('phone', 50)->nullable()->after('email');
            }
            if (!Schema::hasColumn('customers', 'photo')) {
                $table->string('photo', 2048)->nullable()->after('phone');
            }
            if (!Schema::hasColumn('customers', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('photo');
            }
            if (!Schema::hasColumn('customers', 'is_verified')) {
                $table->boolean('is_verified')->default(false)->after('is_active');
            }
        });

        Schema::table('authors', function (Blueprint $table) {
            if (!Schema::hasColumn('authors', 'is_verified')) {
                $table->boolean('is_verified')->default(false)->after('is_active');
            }
        });

        Schema::table('translators', function (Blueprint $table) {
            if (!Schema::hasColumn('translators', 'is_verified')) {
                $table->boolean('is_verified')->default(false)->after('is_active');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('publishers', function (Blueprint $table) {
            $table->dropColumn(array_filter([
                Schema::hasColumn('publishers', 'phone') ? 'phone' : null,
                Schema::hasColumn('publishers', 'photo') ? 'photo' : null,
                Schema::hasColumn('publishers', 'address') ? 'address' : null,
                Schema::hasColumn('publishers', 'website') ? 'website' : null,
                Schema::hasColumn('publishers', 'description') ? 'description' : null,
                Schema::hasColumn('publishers', 'description_bn') ? 'description_bn' : null,
                Schema::hasColumn('publishers', 'is_active') ? 'is_active' : null,
                Schema::hasColumn('publishers', 'is_verified') ? 'is_verified' : null,
            ]));
        });

        Schema::table('customers', function (Blueprint $table) {
            $table->dropColumn(array_filter([
                Schema::hasColumn('customers', 'phone') ? 'phone' : null,
                Schema::hasColumn('customers', 'photo') ? 'photo' : null,
                Schema::hasColumn('customers', 'is_active') ? 'is_active' : null,
                Schema::hasColumn('customers', 'is_verified') ? 'is_verified' : null,
            ]));
        });

        Schema::table('authors', function (Blueprint $table) {
            if (Schema::hasColumn('authors', 'is_verified')) {
                $table->dropColumn('is_verified');
            }
        });

        Schema::table('translators', function (Blueprint $table) {
            if (Schema::hasColumn('translators', 'is_verified')) {
                $table->dropColumn('is_verified');
            }
        });
    }
};

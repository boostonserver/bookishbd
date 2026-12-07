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
        Schema::table('authors', function (Blueprint $table) {
            if (!Schema::hasColumn('authors', 'email')) {
                $table->string('email')->nullable()->unique()->after('name_bn');
            }
            if (!Schema::hasColumn('authors', 'password')) {
                $table->string('password')->nullable()->after('email');
            }
            if (!Schema::hasColumn('authors', 'phone')) {
                $table->string('phone', 50)->nullable()->after('password');
            }
            if (!Schema::hasColumn('authors', 'email_verified_at')) {
                $table->timestamp('email_verified_at')->nullable()->after('phone');
            }
            if (!Schema::hasColumn('authors', 'remember_token')) {
                $table->rememberToken()->after('email_verified_at');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('authors', function (Blueprint $table) {
            $table->dropColumn(array_filter([
                Schema::hasColumn('authors', 'email') ? 'email' : null,
                Schema::hasColumn('authors', 'password') ? 'password' : null,
                Schema::hasColumn('authors', 'phone') ? 'phone' : null,
                Schema::hasColumn('authors', 'email_verified_at') ? 'email_verified_at' : null,
                Schema::hasColumn('authors', 'remember_token') ? 'remember_token' : null,
            ]));
        });
    }
};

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
        $tables = [
            'customer_password_reset_tokens',
            'admin_password_reset_tokens',
            'publisher_password_reset_tokens',
            'author_password_reset_tokens',
        ];

        foreach ($tables as $tableName) {
            if (! Schema::hasTable($tableName)) {
                Schema::create($tableName, function (Blueprint $table) {
                    $table->string('email')->primary();
                    $table->string('token');
                    $table->timestamp('created_at')->nullable();
                });
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customer_password_reset_tokens');
        Schema::dropIfExists('admin_password_reset_tokens');
        Schema::dropIfExists('publisher_password_reset_tokens');
        Schema::dropIfExists('author_password_reset_tokens');
    }
};

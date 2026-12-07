<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('maintenance_runs', function (Blueprint $table): void {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->foreignId('admin_id')->nullable()->constrained('admins')->nullOnDelete();
            $table->string('command_key', 80)->index();
            $table->string('command_label', 160);
            $table->string('display_command', 500);
            $table->string('status', 20)->index();
            $table->integer('exit_code')->nullable();
            $table->longText('output')->nullable();
            $table->timestampTz('started_at')->nullable()->index();
            $table->timestampTz('finished_at')->nullable();
            $table->unsignedBigInteger('duration_ms')->nullable();
            $table->ipAddress('ip_address')->nullable();
            $table->string('user_agent', 500)->nullable();
            $table->timestampsTz();

            $table->index(['status', 'created_at'], 'maintenance_runs_status_created_idx');
            $table->index(['admin_id', 'created_at'], 'maintenance_runs_admin_created_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('maintenance_runs');
    }
};

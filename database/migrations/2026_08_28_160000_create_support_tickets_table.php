<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('support_tickets', function (Blueprint $table) {
            $table->id();
            $table->string('ticket_number', 32)->unique();
            $table->string('user_type', 32)->default('publisher');
            $table->unsignedBigInteger('user_id')->nullable();
            $table->foreignId('publisher_id')->nullable()->constrained('publishers')->cascadeOnDelete();
            $table->foreignId('assigned_to_admin_id')->nullable()->constrained('admins')->nullOnDelete();
            $table->string('category', 64)->default('general_inquiry');
            $table->string('priority', 24)->default('medium');
            $table->string('status', 24)->default('open');
            $table->string('subject', 255);
            $table->timestampTz('last_replied_at')->nullable();
            $table->string('last_replied_by_type', 24)->nullable();
            $table->timestampTz('resolved_at')->nullable();
            $table->timestampTz('closed_at')->nullable();
            $table->timestampsTz();
            $table->softDeletesTz();

            $table->index(['publisher_id', 'status']);
            $table->index(['status', 'priority']);
            $table->index(['category', 'status']);
            $table->index('last_replied_at');
        });

        Schema::create('support_ticket_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ticket_id')->constrained('support_tickets')->cascadeOnDelete();
            $table->string('sender_type', 24); // 'publisher', 'admin', 'customer'
            $table->unsignedBigInteger('sender_id')->nullable();
            $table->string('sender_name', 150)->nullable();
            $table->text('message');
            $table->json('attachments')->nullable();
            $table->boolean('is_internal_note')->default(false);
            $table->timestampsTz();

            $table->index(['ticket_id', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('support_ticket_messages');
        Schema::dropIfExists('support_tickets');
    }
};

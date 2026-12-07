<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('offer_redemptions', function (Blueprint $table): void {
            $table->id();
            $table->ulid('public_id')->unique();
            $table->foreignId('offer_id')->constrained()->restrictOnDelete();
            $table->foreignId('customer_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('order_id')->nullable()->constrained()->nullOnDelete();
            $table->decimal('discount_amount', 15, 2);
            $table->string('currency', 3);
            $table->json('metadata')->nullable();
            $table->timestampTz('redeemed_at')->useCurrent();
            $table->timestampsTz();

            $table->unique(['offer_id', 'order_id'], 'offer_redemptions_offer_order_unique');
            $table->index(
                ['customer_id', 'offer_id', 'redeemed_at'],
                'offer_redemptions_customer_usage_idx'
            );
            $table->index(['offer_id', 'redeemed_at'], 'offer_redemptions_offer_date_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('offer_redemptions');
    }
};

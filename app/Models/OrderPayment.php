<?php

namespace App\Models;

use App\Enums\PaymentStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class OrderPayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'public_id', 'order_id', 'provider', 'method', 'status', 'currency', 'amount',
        'provider_transaction_id', 'provider_reference', 'provider_payload',
        'authorized_at', 'paid_at', 'failed_at', 'refunded_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => PaymentStatus::class,
            'amount' => 'decimal:0',
            'provider_payload' => 'encrypted:array',
            'authorized_at' => 'immutable_datetime',
            'paid_at' => 'immutable_datetime',
            'failed_at' => 'immutable_datetime',
            'refunded_at' => 'immutable_datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(fn (OrderPayment $payment) => $payment->public_id ??= (string) Str::ulid());
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}

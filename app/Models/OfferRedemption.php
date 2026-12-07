<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class OfferRedemption extends Model
{
    protected $fillable = [
        'public_id',
        'offer_id',
        'customer_id',
        'order_id',
        'discount_amount',
        'currency',
        'metadata',
        'redeemed_at',
    ];

    protected function casts(): array
    {
        return [
            'discount_amount' => 'decimal:2',
            'metadata' => 'array',
            'redeemed_at' => 'immutable_datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(
            fn (OfferRedemption $redemption) =>
                $redemption->public_id ??= (string) Str::ulid()
        );
    }

    public function getRouteKeyName(): string
    {
        return 'public_id';
    }

    public function offer(): BelongsTo
    {
        return $this->belongsTo(Offer::class)->withTrashed();
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}

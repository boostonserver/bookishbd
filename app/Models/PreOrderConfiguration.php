<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\PreOrderPaymentRule;
use App\Enums\PreOrderStatus;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

final class PreOrderConfiguration extends Model
{
    protected $fillable = [
        'product_id',
        'status',
        'starts_at',
        'ends_at',
        'expected_release_at',
        'maximum_quantity',
        'allocated_quantity',
        'customer_purchase_limit',
        'payment_rule',
        'fixed_advance_amount',
        'advance_percentage',
        'required_delivery_charge',
        'allow_customer_cancellation',
        'cancellation_until',
        'cancellation_fee_percentage',
        'customer_message',
        'auto_convert_to_regular',
        'version',
    ];

    protected function casts(): array
    {
        return [
            'status' => PreOrderStatus::class,
            'payment_rule' => PreOrderPaymentRule::class,
            'starts_at' => 'immutable_datetime',
            'ends_at' => 'immutable_datetime',
            'expected_release_at' => 'immutable_datetime',
            'maximum_quantity' => 'integer',
            'allocated_quantity' => 'integer',
            'customer_purchase_limit' => 'integer',
            'fixed_advance_amount' => 'decimal:0',
            'advance_percentage' => 'decimal:2',
            'required_delivery_charge' => 'decimal:0',
            'allow_customer_cancellation' => 'boolean',
            'cancellation_until' => 'immutable_datetime',
            'cancellation_fee_percentage' => 'decimal:2',
            'auto_convert_to_regular' => 'boolean',
            'version' => 'integer',
        ];
    }

    public function shouldAutoConvertToRegular(?CarbonInterface $at = null): bool
    {
        if (! (bool) ($this->auto_convert_to_regular ?? true)) {
            return false;
        }

        if (! in_array($this->status, [
            PreOrderStatus::Scheduled,
            PreOrderStatus::Active,
            PreOrderStatus::Delayed,
            PreOrderStatus::Ready,
            PreOrderStatus::Released,
        ], true)) {
            return false;
        }

        if ($this->status === PreOrderStatus::Released) {
            return true;
        }

        $at ??= now();

        if ($this->ends_at === null && $this->expected_release_at === null) {
            return false;
        }

        if ($this->ends_at !== null && $this->ends_at->isAfter($at)) {
            return false;
        }

        if ($this->expected_release_at !== null && $this->expected_release_at->isAfter($at)) {
            return false;
        }

        return true;
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class)->withTrashed();
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}

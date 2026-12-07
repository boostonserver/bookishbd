<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\CouponType;
use App\Support\Money;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Coupon extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'code',
        'name',
        'description',
        'type',
        'amount',
        'max_discount_amount',
        'min_spend',
        'max_spend',
        'exclude_sale_items',
        'allow_on_combos',
        'allow_on_preorders',
        'individual_use_only',
        'target_type',
        'target_ids',
        'customer_emails',
        'customer_phones',
        'usage_limit_total',
        'usage_limit_per_user',
        'total_used',
        'starts_at',
        'expires_at',
        'is_active',
        'created_by',
    ];

    protected $casts = [
        'type' => CouponType::class,
        'amount' => 'decimal:0',
        'max_discount_amount' => 'decimal:0',
        'min_spend' => 'decimal:0',
        'max_spend' => 'decimal:0',
        'exclude_sale_items' => 'boolean',
        'allow_on_combos' => 'boolean',
        'allow_on_preorders' => 'boolean',
        'individual_use_only' => 'boolean',
        'target_ids' => 'array',
        'customer_emails' => 'array',
        'customer_phones' => 'array',
        'usage_limit_total' => 'integer',
        'usage_limit_per_user' => 'integer',
        'total_used' => 'integer',
        'starts_at' => 'datetime',
        'expires_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    public function usages(): HasMany
    {
        return $this->hasMany(CouponUsage::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'created_by');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)
            ->where(function (Builder $q): void {
                $q->whereNull('starts_at')
                    ->orWhere('starts_at', '<=', now());
            })
            ->where(function (Builder $q): void {
                $q->whereNull('expires_at')
                    ->orWhere('expires_at', '>=', now());
            });
    }

    public function isExpired(): bool
    {
        return $this->expires_at !== null && $this->expires_at->isPast();
    }

    public function hasStarted(): bool
    {
        return $this->starts_at === null || $this->starts_at->isPast();
    }

    public function hasReachedTotalLimit(): bool
    {
        return $this->usage_limit_total !== null && $this->total_used >= $this->usage_limit_total;
    }

    public function userUsageCount(?int $customerId = null, ?string $email = null, ?string $phone = null): int
    {
        if ($customerId === null && empty($email) && empty($phone)) {
            return 0;
        }

        return $this->usages()
            ->where(function (Builder $query) use ($customerId, $email, $phone): void {
                if ($customerId !== null) {
                    $query->orWhere('customer_id', $customerId);
                }
                if (! empty($email)) {
                    $query->orWhere('customer_email', strtolower(trim($email)));
                }
                if (! empty($phone)) {
                    $query->orWhere('customer_phone', trim($phone));
                }
            })
            ->count();
    }

    public function hasReachedUserLimit(?int $customerId = null, ?string $email = null, ?string $phone = null): bool
    {
        if ($this->usage_limit_per_user === null) {
            return false;
        }

        return $this->userUsageCount($customerId, $email, $phone) >= $this->usage_limit_per_user;
    }

    /**
     * Calculate coupon discount in minor currency units (paisa).
     */
    public function calculateDiscount(int $eligibleSubtotalMinor, int $shippingMinor = 0): int
    {
        if ($eligibleSubtotalMinor <= 0 && $this->type !== CouponType::FreeShipping) {
            return 0;
        }

        return match ($this->type) {
            CouponType::Percentage => $this->calculatePercentageDiscount($eligibleSubtotalMinor),
            CouponType::FixedCart => min($eligibleSubtotalMinor, Money::toMinor((float) $this->amount)),
            CouponType::FreeShipping => max(0, $shippingMinor),
        };
    }

    private function calculatePercentageDiscount(int $eligibleSubtotalMinor): int
    {
        $basisPoints = (int) round(((float) $this->amount) * 100);
        $discount = Money::percentage($eligibleSubtotalMinor, $basisPoints);

        if ($this->max_discount_amount !== null && (float) $this->max_discount_amount > 0) {
            $maxDiscountMinor = Money::toMinor((float) $this->max_discount_amount);
            $discount = min($discount, $maxDiscountMinor);
        }

        return min($discount, $eligibleSubtotalMinor);
    }
}

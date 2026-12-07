<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\DiscountMethod;
use App\Enums\OfferKind;
use App\Enums\OfferStatus;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Offer extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'public_id',
        'name',
        'slug',
        'kind',
        'publisher_id',
        'status',
        'discount_method',
        'discount_value',
        'currency',
        'minimum_subtotal',
        'minimum_quantity',
        'maximum_discount',
        'applies_to_sale_products',
        'custom_delivery_charge',
        'delivery_charge_inside_dhaka',
        'delivery_charge_sub_area',
        'delivery_charge_outside_dhaka',
        'delivery_charge_sundarban',
        'delivery_charge_sundarban_inside_dhaka',
        'delivery_charge_sundarban_sub_area',
        'delivery_charge_sundarban_outside_dhaka',
        'badge_text',
        'image',
        'description',
        'priority',
        'is_featured',
        'usage_limit',
        'per_customer_limit',
        'starts_at',
        'ends_at',
        'version',
    ];

    protected function casts(): array
    {
        return [
            'kind' => OfferKind::class,
            'publisher_id' => 'integer',
            'status' => OfferStatus::class,
            'discount_method' => DiscountMethod::class,
            'discount_value' => 'decimal:4',
            'minimum_subtotal' => 'decimal:2',
            'minimum_quantity' => 'integer',
            'maximum_discount' => 'decimal:2',
            'applies_to_sale_products' => 'boolean',
            'custom_delivery_charge' => 'decimal:2',
            'delivery_charge_inside_dhaka' => 'decimal:2',
            'delivery_charge_sub_area' => 'decimal:2',
            'delivery_charge_outside_dhaka' => 'decimal:2',
            'delivery_charge_sundarban' => 'decimal:2',
            'delivery_charge_sundarban_inside_dhaka' => 'decimal:2',
            'delivery_charge_sundarban_sub_area' => 'decimal:2',
            'delivery_charge_sundarban_outside_dhaka' => 'decimal:2',
            'priority' => 'integer',
            'is_featured' => 'boolean',
            'usage_limit' => 'integer',
            'per_customer_limit' => 'integer',
            'redemption_count' => 'integer',
            'starts_at' => 'immutable_datetime',
            'ends_at' => 'immutable_datetime',
            'version' => 'integer',
        ];
    }

    public function getDeliveryChargeForZone(string $zoneCode, string $shippingMethod = 'home_delivery'): ?float
    {
        if ($shippingMethod === 'courier_sundarban') {
            $sundarbanRate = match ($zoneCode) {
                'inside_dhaka' => $this->delivery_charge_sundarban_inside_dhaka,
                'dhaka_sub_area' => $this->delivery_charge_sundarban_sub_area,
                'outside_dhaka' => $this->delivery_charge_sundarban_outside_dhaka,
                default => null,
            };

            if ($sundarbanRate !== null) {
                return (float) $sundarbanRate;
            }

            if ($this->delivery_charge_sundarban !== null) {
                return (float) $this->delivery_charge_sundarban;
            }

            return $this->custom_delivery_charge !== null ? (float) $this->custom_delivery_charge : null;
        }

        $rate = match ($zoneCode) {
            'inside_dhaka' => $this->delivery_charge_inside_dhaka,
            'dhaka_sub_area' => $this->delivery_charge_sub_area,
            'outside_dhaka' => $this->delivery_charge_outside_dhaka,
            default => null,
        };

        if ($rate !== null) {
            return (float) $rate;
        }

        return $this->custom_delivery_charge !== null ? (float) $this->custom_delivery_charge : null;
    }

    protected static function booted(): void
    {
        static::creating(function (Offer $offer): void {
            if (blank($offer->public_id)) {
                $offer->public_id = (string) Str::ulid();
            }

            if (blank($offer->slug)) {
                $offer->slug = Str::slug($offer->name);
            }
        });
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function publisher(): BelongsTo
    {
        return $this->belongsTo(Publisher::class);
    }

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'offer_product')
            ->withTimestamps();
    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class, 'category_offer')
            ->withTimestamps();
    }

    public function comboItems(): HasMany
    {
        return $this->hasMany(OfferComboItem::class)
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    public function comboProducts(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'offer_combo_items')
            ->withPivot(['quantity', 'sort_order'])
            ->withTimestamps()
            ->orderByPivot('sort_order');
    }

    public function redemptions(): HasMany
    {
        return $this->hasMany(OfferRedemption::class);
    }

    public function scopeActiveAt(
        Builder $query,
        ?CarbonInterface $at = null
    ): Builder {
        $at ??= now();

        return $query
            ->where('status', OfferStatus::Active->value)
            ->where(function (Builder $query) use ($at): void {
                $query->whereNull('starts_at')->orWhere('starts_at', '<=', $at);
            })
            ->where(function (Builder $query) use ($at): void {
                $query->whereNull('ends_at')->orWhere('ends_at', '>=', $at);
            })
            ->where(function (Builder $query): void {
                $query
                    ->whereNull('usage_limit')
                    ->orWhereColumn('redemption_count', '<', 'usage_limit');
            });
    }

    public function scopeSpecialDiscounts(Builder $query): Builder
    {
        return $query->where('kind', OfferKind::SpecialDiscount->value);
    }

    public function scopeCombos(Builder $query): Builder
    {
        return $query->where('kind', OfferKind::Combo->value);
    }

    public function isCurrentlyActive(?CarbonInterface $at = null): bool
    {
        $at ??= now();

        if ($this->status !== OfferStatus::Active) {
            return false;
        }

        if ($this->starts_at !== null && $this->starts_at->isAfter($at)) {
            return false;
        }

        if ($this->ends_at !== null && $this->ends_at->isBefore($at)) {
            return false;
        }

        return $this->usage_limit === null
            || $this->redemption_count < $this->usage_limit;
    }

    public function getImageUrlAttribute(): ?string
    {
        if (blank($this->image)) {
            return null;
        }

        if (Str::startsWith($this->image, ['http://', 'https://', '//'])) {
            return $this->image;
        }

        $cleanPath = ltrim($this->image, '/');
        if (Str::startsWith($cleanPath, 'storage/')) {
            $cleanPath = substr($cleanPath, 8);
        }

        return asset('storage/' . $cleanPath);
    }
}

<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

final class DeliveryZoneRule extends Model
{
    protected $fillable = [
        'zone_code',
        'zone_name',
        'shipping_method',
        'method_name',
        'base_weight_grams',
        'base_charge',
        'incremental_charge_per_kg',
        'sub_areas',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'base_weight_grams' => 'integer',
            'base_charge' => 'decimal:0',
            'incremental_charge_per_kg' => 'decimal:0',
            'sub_areas' => 'array',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }
}

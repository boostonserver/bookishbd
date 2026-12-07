<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

final class DeliveryRate extends Model
{
    protected $fillable = [
        'name',
        'district',
        'charge',
        'free_shipping_threshold',
        'priority',
        'is_default',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'charge' => 'decimal:2',
            'free_shipping_threshold' => 'decimal:2',
            'priority' => 'integer',
            'is_default' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }
}

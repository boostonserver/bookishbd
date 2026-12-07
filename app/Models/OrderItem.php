<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id', 'product_id', 'product_public_id', 'sku', 'name', 'product_type',
        'line_type', 'offer_id', 'pre_order_configuration_id',
        'unit_price', 'compare_at_price', 'cost_price', 'quantity', 'discount_total',
        'tax_total', 'line_total', 'required_payment_amount', 'balance_due',
        'fulfillment_not_before', 'track_inventory', 'allow_backorder', 'weight_grams',
        'product_snapshot',
    ];

    protected function casts(): array
    {
        return [
            'unit_price' => 'decimal:0',
            'compare_at_price' => 'decimal:0',
            'cost_price' => 'decimal:0',
            'quantity' => 'integer',
            'discount_total' => 'decimal:0',
            'tax_total' => 'decimal:0',
            'line_total' => 'decimal:0',
            'required_payment_amount' => 'decimal:0',
            'balance_due' => 'decimal:0',
            'fulfillment_not_before' => 'immutable_datetime',
            'track_inventory' => 'boolean',
            'allow_backorder' => 'boolean',
            'weight_grams' => 'integer',
            'product_snapshot' => 'array',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class)->withTrashed();
    }

    public function inventoryMovements(): HasMany
    {
        return $this->hasMany(InventoryMovement::class);
    }

    public function offer(): BelongsTo
    {
        return $this->belongsTo(Offer::class);
    }

    public function preOrderConfiguration(): BelongsTo
    {
        return $this->belongsTo(PreOrderConfiguration::class);
    }
}

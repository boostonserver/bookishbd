<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductMetric extends Model
{

    protected $fillable = [
        'product_id',
        'views',
        'cart_adds',
        'wishlist_adds',
        'orders',
        'sold_quantity',
        'rating_average',
        'rating_count',
        'popularity_score',
    ];

    protected $casts = [
        'rating_average' => 'decimal:2',
        'popularity_score' => 'decimal:2',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}

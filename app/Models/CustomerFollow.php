<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class CustomerFollow extends Model
{
    use HasFactory;

    protected $table = 'customer_follows';

    protected $fillable = [
        'customer_id',
        'followable_type',
        'followable_id',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function followable(): MorphTo
    {
        return $this->morphTo();
    }
}


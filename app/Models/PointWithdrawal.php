<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class PointWithdrawal extends Model
{
    use HasFactory;

    public const STATUS_PENDING = 'pending';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';

    protected $fillable = [
        'public_id',
        'customer_id',
        'points_requested',
        'amount_bdt',
        'conversion_rate',
        'payment_method',
        'account_number',
        'account_details',
        'status',
        'admin_trx_id',
        'admin_note',
        'processed_by',
        'processed_at',
    ];

    protected $casts = [
        'points_requested' => 'integer',
        'amount_bdt' => 'decimal:0',
        'conversion_rate' => 'decimal:4',
        'processed_at' => 'datetime',
    ];

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (PointWithdrawal $withdrawal) {
            if (empty($withdrawal->public_id)) {
                $withdrawal->public_id = (string) Str::ulid();
            }
        });
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function processor(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'processed_by');
    }

    public function transaction(): HasOne
    {
        return $this->hasOne(CustomerPointTransaction::class, 'withdrawal_id');
    }

    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    public function isApproved(): bool
    {
        return $this->status === self::STATUS_APPROVED;
    }

    public function isRejected(): bool
    {
        return $this->status === self::STATUS_REJECTED;
    }
}

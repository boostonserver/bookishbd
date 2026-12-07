<?php

namespace App\Models;

use App\Enums\FulfillmentStatus;
use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'public_id', 'order_number', 'idempotency_key', 'request_fingerprint', 'access_token',
        'customer_id', 'user_id',
        'status', 'payment_status', 'fulfillment_status', 'preorder_fulfillment_status',
        'source', 'order_kind', 'contains_combo', 'contains_preorder', 'currency',
        'subtotal', 'discount_total', 'shipping_total', 'tax_total', 'grand_total',
        'amount_due_now', 'balance_due', 'wallet_deduction', 'points_awarded', 'points_amount', 'item_count',
        'customer_name', 'customer_email', 'customer_phone',
        'shipping_address_line_1', 'shipping_address_line_2', 'shipping_area',
        'shipping_district', 'shipping_postcode', 'shipping_country', 'shipping_method',
        'payment_method', 'coupon_code', 'courier_name', 'tracking_code',
        'customer_note', 'admin_note', 'ip_address', 'user_agent', 'metadata',
        'placed_at', 'confirmed_at', 'shipped_at', 'delivered_at', 'cancelled_at',
        'inventory_released_at', 'version',
    ];

    protected $hidden = [
        'idempotency_key',
        'request_fingerprint',
        'access_token',
        'ip_address',
        'user_agent',
    ];

    protected function casts(): array
    {
        return [
            'status' => OrderStatus::class,
            'payment_status' => PaymentStatus::class,
            'fulfillment_status' => FulfillmentStatus::class,
            'payment_method' => PaymentMethod::class,
            'subtotal' => 'decimal:0',
            'discount_total' => 'decimal:0',
            'shipping_total' => 'decimal:0',
            'tax_total' => 'decimal:0',
            'grand_total' => 'decimal:0',
            'amount_due_now' => 'decimal:0',
            'balance_due' => 'decimal:0',
            'wallet_deduction' => 'decimal:0',
            'points_awarded' => 'boolean',
            'points_amount' => 'integer',
            'contains_combo' => 'boolean',
            'contains_preorder' => 'boolean',
            'item_count' => 'integer',
            'metadata' => 'array',
            'placed_at' => 'immutable_datetime',
            'confirmed_at' => 'immutable_datetime',
            'shipped_at' => 'immutable_datetime',
            'delivered_at' => 'immutable_datetime',
            'cancelled_at' => 'immutable_datetime',
            'inventory_released_at' => 'immutable_datetime',
            'version' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Order $order): void {
            $order->public_id ??= (string) Str::ulid();
            $order->access_token ??= hash('sha256', Str::random(80));
            $order->placed_at ??= now();
        });
    }

    public function getRouteKeyName(): string
    {
        return 'public_id';
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    /** @deprecated Retain temporarily only if legacy orders still use the users table. */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class)->orderBy('id');
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(OrderStatusHistory::class)->orderBy('created_at')->orderBy('id');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(OrderPayment::class)->latest('id');
    }

    public function inventoryMovements(): HasMany
    {
        return $this->hasMany(InventoryMovement::class)->orderBy('id');
    }

    public function scopeStatus(Builder $query, OrderStatus|string|null $status): Builder
    {
        if ($status === null || $status === '') {
            return $query;
        }

        return $query->where('status', $status instanceof OrderStatus ? $status->value : $status);
    }
}

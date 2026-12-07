<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Spatie\Permission\Traits\HasRoles;

class Customer extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, HasRoles, Notifiable, SoftDeletes;

    protected string $guard_name = 'customer';

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'photo',
        'point_balance',
        'wallet_balance',
        'is_active',
        'is_verified',
        'email_verified_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'point_balance' => 'integer',
            'wallet_balance' => 'decimal:0',
            'is_active' => 'boolean',
            'is_verified' => 'boolean',
        ];
    }

    public function walletTransactions(): HasMany
    {
        return $this->hasMany(CustomerWalletTransaction::class)->latest('id');
    }

    public function walletWithdrawals(): HasMany
    {
        return $this->hasMany(CustomerWalletWithdrawal::class)->latest('id');
    }

    public function pointTransactions(): HasMany
    {
        return $this->hasMany(CustomerPointTransaction::class)->latest('id');
    }

    public function pointWithdrawals(): HasMany
    {
        return $this->hasMany(PointWithdrawal::class)->latest('id');
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function addresses(): HasMany
    {
        return $this->hasMany(CustomerAddress::class)->orderByDesc('is_default')->latest('id');
    }

    public function wishlistProducts(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'customer_product_wishlists')
            ->withTimestamps()
            ->orderByPivot('created_at', 'desc');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(ProductReview::class)->latest('id');
    }

    public function getPhotoUrlAttribute(): ?string
    {
        if (blank($this->photo)) {
            return null;
        }

        $photo = (string) $this->photo;

        if (Str::startsWith($photo, ['http://', 'https://', '//'])) {
            return $photo;
        }

        $cleanPath = ltrim($photo, '/');
        if (Str::startsWith($cleanPath, 'storage/')) {
            $cleanPath = substr($cleanPath, 8);
        }

        return asset('storage/' . $cleanPath);
    }

    public function adminlte_image(): string
    {
        if ($this->photo_url) {
            return $this->photo_url;
        }

        return 'https://ui-avatars.com/api/?'.http_build_query([
            'name' => $this->name ?: 'Customer',
            'background' => '0D8ABC',
            'color' => 'fff',
            'size' => 128,
        ]);
    }

    public function adminlte_desc(): string
    {
        return 'Customer (গ্রাহক)';
    }

    public function adminlte_profile_url(): string
    {
        return 'customer.account.profile.edit';
    }

    /**
     * Customer follows relationship.
     */
    public function follows(): HasMany
    {
        return $this->hasMany(CustomerFollow::class);
    }

    public function followedAuthors(): BelongsToMany
    {
        return $this->morphedByMany(Author::class, 'followable', 'customer_follows')
            ->withTimestamps();
    }

    public function followedPublishers(): BelongsToMany
    {
        return $this->morphedByMany(Publisher::class, 'followable', 'customer_follows')
            ->withTimestamps();
    }

    public function isFollowing(Model $model): bool
    {
        return $this->follows()
            ->where('followable_type', $model->getMorphClass())
            ->where('followable_id', $model->getKey())
            ->exists();
    }

    public function follow(Model $model): bool
    {
        if ($this->isFollowing($model)) {
            return false;
        }

        $this->follows()->create([
            'followable_type' => $model->getMorphClass(),
            'followable_id' => $model->getKey(),
        ]);

        return true;
    }

    public function unfollow(Model $model): bool
    {
        return (bool) $this->follows()
            ->where('followable_type', $model->getMorphClass())
            ->where('followable_id', $model->getKey())
            ->delete();
    }

    public function toggleFollow(Model $model): bool
    {
        if ($this->isFollowing($model)) {
            $this->unfollow($model);
            return false;
        }

        $this->follow($model);
        return true;
    }

    /**
     * Determine if the customer has verified their email address.
     */
    public function hasVerifiedEmail(): bool
    {
        try {
            if (function_exists('setting') && setting('customer_email_verification', 'optional') !== 'mandatory') {
                return true;
            }
        } catch (\Throwable $e) {
            // Failsafe fallback
        }

        return ! is_null($this->email_verified_at);
    }

    /**
     * Mark the customer's email as verified.
     */
    public function markEmailAsVerified(): bool
    {
        return $this->forceFill([
            'email_verified_at' => $this->freshTimestamp(),
            'is_verified' => true,
        ])->save();
    }

    /**
     * Send the email verification notification.
     */
    public function sendEmailVerificationNotification(): void
    {
        try {
            $this->notify(new \App\Notifications\CustomerVerifyEmail);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('Customer verification email delivery failed: ' . $e->getMessage());
        }
    }

    /**
     * Send the password reset notification.
     */
    public function sendPasswordResetNotification($token): void
    {
        $this->notify(new \Modules\Customer\Notifications\CustomerResetPasswordNotification($token));
    }
}

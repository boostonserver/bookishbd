<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Spatie\Permission\Traits\HasRoles;

class Publisher extends Authenticatable
{
    use HasFactory, HasRoles, Notifiable, SoftDeletes;

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'photo',
        'address',
        'website',
        'description',
        'description_bn',
        'is_active',
        'is_verified',
        'email_verified_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'is_verified' => 'boolean',
        ];
    }

    public function products(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function tickets(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(SupportTicket::class, 'publisher_id')->latest();
    }

    /**
     * Customers following this publisher.
     */
    public function followers(): \Illuminate\Database\Eloquent\Relations\MorphToMany
    {
        return $this->morphToMany(Customer::class, 'followable', 'customer_follows')
            ->withTimestamps();
    }

    public function followersCount(): int
    {
        return $this->followers()->count();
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

    public function getLogoAttribute(): ?string
    {
        return $this->photo;
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeSearch(Builder $query, ?string $search): Builder
    {
        if (blank($search)) {
            return $query;
        }

        $term = '%' . addcslashes(trim($search), '\\%_') . '%';

        return $query->where(function (Builder $q) use ($term): void {
            $q->where('name', 'like', $term)
                ->orWhere('email', 'like', $term)
                ->orWhere('phone', 'like', $term);
        });
    }

    public function adminlte_image(): string
    {
        if ($this->photo_url) {
            return $this->photo_url;
        }

        return 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&rounded=true&background=2271b1&color=ffffff&bold=true&size=128';
    }

    public function adminlte_desc(): string
    {
        return 'Publisher (প্রকাশক)';
    }

    public function adminlte_profile_url(): string
    {
        return 'publisher.profile.edit';
    }
}

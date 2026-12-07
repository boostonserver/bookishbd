<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use Spatie\Permission\Traits\HasRoles;

class Author extends Authenticatable
{
    use HasFactory, HasRoles, Notifiable, SoftDeletes;

    protected $fillable = [
        'name',
        'name_bn',
        'slug',
        'email',
        'password',
        'phone',
        'bio',
        'bio_bn',
        'photo',
        'website',
        'birth_date',
        'death_date',
        'country_code',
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
            'birth_date' => 'date',
            'death_date' => 'date',
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'is_verified' => 'boolean',
        ];
    }

    /**
     * Sellable book products associated with the author.
     */
    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'author_book', 'author_id', 'product_id')
            ->withPivot('position')
            ->orderByPivot('position');
    }

    public function translatedProducts(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'translator_book', 'translator_id', 'product_id')
            ->withPivot('position')
            ->orderByPivot('position');
    }

    public function editedProducts(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'editor_book', 'editor_id', 'product_id')
            ->withPivot('position')
            ->orderByPivot('position');
    }

    /**
     * Customers following this author.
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
                ->orWhere('name_bn', 'like', $term)
                ->orWhere('slug', 'like', $term);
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
        return 'Author (লেখক)';
    }

    public function adminlte_profile_url(): string
    {
        return 'author.profile.edit';
    }
}

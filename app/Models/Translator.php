<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Translator extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'translators';

    protected $fillable = [
        'name',
        'name_bn',
        'slug',
        'bio',
        'bio_bn',
        'photo',
        'website',
        'birth_date',
        'death_date',
        'country_code',
        'is_active',
        'is_verified',
    ];

    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
            'death_date' => 'date',
            'is_active' => 'boolean',
            'is_verified' => 'boolean',
        ];
    }

    /**
     * Sellable book products translated by this translator.
     */
    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'translator_book', 'translator_id', 'product_id')
            ->withPivot('position')
            ->orderByPivot('position');
    }

    /**
     * Customers following this translator.
     */
    public function followers(): BelongsToMany
    {
        return $this->belongsToMany(Customer::class, 'translator_follows', 'translator_id', 'customer_id')
            ->withTimestamps();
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
}

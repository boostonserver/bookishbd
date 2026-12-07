<?php

namespace App\Models;

use App\Enums\ProductStatus;
use App\Enums\ProductType;
use App\Enums\PreOrderStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'public_id',
        'name',
        'slug',
        'sku',
        'type',
        'status',
        'currency',
        'price',
        'compare_at_price',
        'cost_price',
        'short_description',
        'description',
        'track_inventory',
        'stock_quantity',
        'low_stock_threshold',
        'allow_backorder',
        'weight_grams',
        'is_featured',
        'sort_order',
        'meta_title',
        'meta_description',
        'published_at',
        'version',
        'publisher_id',
        'edition',
        'binding',
        'print_type',
        'isbn',
        'number_of_pages',
        'language',
        'country',
        'notice',
        'sample_pdf',
        'rating_average',
        'rating_count',
    ];

    protected function casts(): array
    {
        return [
            'type' => ProductType::class,
            'status' => ProductStatus::class,
            'price' => 'decimal:0',
            'compare_at_price' => 'decimal:0',
            'cost_price' => 'decimal:0',
            'track_inventory' => 'boolean',
            'stock_quantity' => 'integer',
            'low_stock_threshold' => 'integer',
            'allow_backorder' => 'boolean',
            'weight_grams' => 'integer',
            'number_of_pages' => 'integer',
            'is_featured' => 'boolean',
            'sort_order' => 'integer',
            'version' => 'integer',
            'rating_average' => 'float',
            'rating_count' => 'integer',
            'published_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Product $product): void {
            $product->public_id ??= (string) Str::ulid();
            $product->slug ??= Str::slug($product->name);
        });
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class)->withTimestamps();
    }

    public function authors(): BelongsToMany
    {
        return $this->belongsToMany(Author::class, 'author_book', 'product_id', 'author_id')
            ->withPivot('position')
            ->orderByPivot('position');
    }

    public function translators(): BelongsToMany
    {
        return $this->belongsToMany(Author::class, 'translator_book', 'product_id', 'translator_id')
            ->withPivot('position')
            ->orderByPivot('position');
    }

    public function editors(): BelongsToMany
    {
        return $this->belongsToMany(Author::class, 'editor_book', 'product_id', 'editor_id')
            ->withPivot('position')
            ->orderByPivot('position');
    }

    public function publisher(): BelongsTo
    {
        return $this->belongsTo(Publisher::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(ProductReview::class);
    }

    public function approvedReviews(): HasMany
    {
        return $this->reviews()->where('status', 'approved')->latest('published_at');
    }

    public function recalculateRating(): void
    {
        $approved = $this->approvedReviews();
        $count = (clone $approved)->count();
        $avg = $count > 0 ? round((float) (clone $approved)->avg('rating'), 2) : 0.00;

        $this->forceFill([
            'rating_average' => $avg,
            'rating_count' => $count,
        ])->saveQuietly();
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    public function primaryImage(): HasOne
    {
        return $this->hasOne(ProductImage::class)
            ->where('is_primary', true)
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query
            ->where('status', ProductStatus::Active->value)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    public function getIsInStockAttribute(): bool
    {
        if (!$this->track_inventory) {
            return true;
        }

        return $this->stock_quantity > 0 || $this->allow_backorder;
    }

    public function specialOffers(): BelongsToMany
    {
        return $this->belongsToMany(Offer::class, 'offer_product')
            ->withTimestamps();
    }

    public function comboOffers(): BelongsToMany
    {
        return $this->belongsToMany(Offer::class, 'offer_combo_items')
            ->withPivot(['quantity', 'sort_order'])
            ->withTimestamps();
    }

    public function metrics(): HasOne
    {
        return $this->hasOne(ProductMetric::class);
    }

    public function recentViews(): HasMany
    {
        return $this->hasMany(RecentProductView::class);
    }

    public function preOrderConfiguration(): HasOne
    {
        return $this->hasOne(PreOrderConfiguration::class);
    }

    public function getIsPreOrderAttribute(): bool
    {
        $configuration = $this->relationLoaded('preOrderConfiguration')
            ? $this->preOrderConfiguration
            : $this->preOrderConfiguration()->first();

        if ($configuration === null || $configuration->status === PreOrderStatus::Ended) {
            return false;
        }

        return ! $configuration->shouldAutoConvertToRegular();
    }

    public function getSamplePdfUrlAttribute(): ?string
    {
        if (empty($this->sample_pdf)) {
            return null;
        }

        if (Str::startsWith($this->sample_pdf, ['http://', 'https://'])) {
            return $this->sample_pdf;
        }

        return route('products.sample-preview', ['product' => $this->slug]);
    }

    public function hasSamplePdf(): bool
    {
        return !empty($this->sample_pdf);
    }

    public function getPrimaryImageUrlAttribute(): string
    {
        $primary = $this->relationLoaded('primaryImage')
            ? $this->primaryImage
            : $this->primaryImage()->first();

        if ($primary && filled($primary->url)) {
            return (string) $primary->url;
        }

        return asset('images/fallback-book.webp');
    }

    public function getImageUrlAttribute(): string
    {
        return $this->getPrimaryImageUrlAttribute();
    }
}

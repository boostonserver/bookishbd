<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class MenuItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'menu_id',
        'parent_id',
        'title',
        'url',
        'type',
        'target',
        'icon',
        'badge_text',
        'badge_color',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'parent_id' => 'integer',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function menu(): BelongsTo
    {
        return $this->belongsTo(Menu::class);
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    public function allChildren(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id')
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    public function hasChildren(): bool
    {
        return $this->children->isNotEmpty();
    }

    public function formattedUrl(): string
    {
        $url = trim((string) $this->url);

        if ($url === '' || $url === '#') {
            return '#';
        }

        if (Str::startsWith($url, ['http://', 'https://', '//', 'javascript:'])) {
            return $url;
        }

        return url($url);
    }

    public function isCurrent(): bool
    {
        $target = $this->formattedUrl();
        if ($target === '#' || Str::startsWith($target, 'javascript:')) {
            return false;
        }

        $current = url()->current();

        return $target === $current || $target === request()->fullUrl();
    }
}

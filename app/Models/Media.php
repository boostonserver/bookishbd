<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Media extends Model
{
    use HasFactory;

    protected $table = 'media';

    protected $fillable = [
        'disk',
        'path',
        'file_name',
        'original_name',
        'mime_type',
        'size_bytes',
        'width',
        'height',
        'title',
        'alt_text',
        'caption',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'size_bytes' => 'integer',
            'width' => 'integer',
            'height' => 'integer',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    protected $appends = [
        'url',
        'formatted_size',
        'dimensions_text',
    ];

    public function url(): Attribute
    {
        return Attribute::make(
            get: function (): string {
                if (blank($this->path)) {
                    return asset('images/placeholder.png');
                }

                if (Str::startsWith($this->path, ['http://', 'https://', '//'])) {
                    return $this->path;
                }

                $cleanPath = ltrim($this->path, '/');
                if (Str::startsWith($cleanPath, 'storage/')) {
                    $cleanPath = substr($cleanPath, 8);
                }

                return asset('storage/' . $cleanPath);
            }
        );
    }

    public function formattedSize(): Attribute
    {
        return Attribute::make(
            get: function (): string {
                $bytes = (int) ($this->size_bytes ?? 0);
                if ($bytes <= 0) {
                    return '0 B';
                }

                $units = ['B', 'KB', 'MB', 'GB', 'TB'];
                $pow = min((int) floor(log($bytes, 1024)), count($units) - 1);
                $bytes /= 1024 ** $pow;

                return round($bytes, 2) . ' ' . $units[$pow];
            }
        );
    }

    public function dimensionsText(): Attribute
    {
        return Attribute::make(
            get: function (): ?string {
                if ($this->width && $this->height) {
                    return "{$this->width} × {$this->height}";
                }

                return null;
            }
        );
    }

    public function scopeSearch(Builder $query, ?string $search): Builder
    {
        if (blank($search)) {
            return $query;
        }

        $term = '%' . addcslashes(trim($search), '\\%_') . '%';

        return $query->where(function (Builder $q) use ($term): void {
            $q->where('title', 'like', $term)
                ->orWhere('original_name', 'like', $term)
                ->orWhere('file_name', 'like', $term)
                ->orWhere('alt_text', 'like', $term);
        });
    }

    public function scopeByDate(Builder $query, ?string $yearMonth): Builder
    {
        if (blank($yearMonth) || $yearMonth === 'all') {
            return $query;
        }

        $parts = explode('-', $yearMonth);
        if (count($parts) === 2 && is_numeric($parts[0]) && is_numeric($parts[1])) {
            return $query->whereYear('created_at', (int) $parts[0])
                ->whereMonth('created_at', (int) $parts[1]);
        }

        return $query;
    }
}

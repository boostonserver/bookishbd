<?php

namespace App\Models\Traits;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * @mixin Model
 *
 * @method static void creating(callable $callback)
 * @method static void updating(callable $callback)
 */
trait Sluggable
{
    public function getRouteKeyName(): string
    {
        return $this->getSlugColumn() ?? 'slug';
    }

    protected static function bootSluggable(): void
    {
        static::creating(function (Model $model) {
            $slugColumn = $model->getSlugColumn();
            $sourceColumn = $model->getSlugSourceColumn();

            if (blank($model->{$slugColumn})) {
                $model->{$slugColumn} = static::generateUniqueSlug(
                    $model,
                    $model->{$sourceColumn}
                );
            }
        });

        static::updating(function (Model $model) {
            $slugColumn = $model->getSlugColumn();
            $sourceColumn = $model->getSlugSourceColumn();

            if (
                $model->isDirty($sourceColumn) &&
                blank($model->{$slugColumn})
            ) {
                $model->{$slugColumn} = static::generateUniqueSlug(
                    $model,
                    $model->{$sourceColumn}
                );
            }
        });
    }

    protected static function generateUniqueSlug(
        Model $model,
        string $value
    ): string {
        $slug = Str::slug($value);
        $originalSlug = $slug;
        $count = 1;

        while (
            $model->newQuery()
            ->when(
                $model->exists,
                fn($query) => $query->whereKeyNot($model->getKey())
            )
            ->where($model->getSlugColumn(), $slug)
            ->exists()
        ) {
            $slug = "{$originalSlug}-{$count}";
            $count++;
        }

        return $slug;
    }

    public function getSlugColumn(): string
    {
        return property_exists($this, 'slugColumn')
            ? $this->slugColumn
            : 'slug';
    }

    public function getSlugSourceColumn(): string
    {
        return property_exists($this, 'slugSourceColumn')
            ? $this->slugSourceColumn
            : 'name';
    }
}
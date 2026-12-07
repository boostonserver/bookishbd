<?php

declare(strict_types=1);

namespace App\Services\Author;

use App\Enums\ProductStatus;
use App\Models\Author;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

final class PopularAuthorService
{
    /**
     * Increment this whenever the cached payload structure changes.
     */
    private const CACHE_VERSION = 'v2';

    /**
     * @return Collection<int, Author>
     */
    public function homepage(int $limit = 4): Collection
    {
        $limit = max(1, min($limit, 12));

        $ttlSeconds = max(
            30,
            (int) config(
                'catalog.storefront.popular_authors.cache_ttl_seconds',
                300
            )
        );

        $key = sprintf(
            'storefront:popular-authors:%s:%d',
            self::CACHE_VERSION,
            $limit
        );

        /*
         * Important:
         *
         * Do NOT cache Eloquent models / Collections here.
         *
         * Cache only scalar arrays. This prevents stale serialized
         * model classes from becoming __PHP_Incomplete_Class after
         * deployments or class changes.
         */
        $payload = Cache::remember(
            $key,
            $ttlSeconds,
            fn(): array => $this->buildCachePayload($limit)
        );

        /*
         * Defensive recovery.
         *
         * If an old/corrupted cache value somehow exists under this
         * key, invalidate it instead of returning an invalid type.
         */
        if (!$this->isValidPayload($payload)) {
            Cache::forget($key);

            $payload = $this->buildCachePayload($limit);

            Cache::put(
                $key,
                $payload,
                $ttlSeconds
            );
        }

        /*
         * Rehydrate Author models in memory.
         *
         * This does not execute another database query.
         */
        return Author::query()->hydrate($payload);
    }

    /**
     * Build a cache-safe scalar representation.
     *
     * @return array<int, array<string, mixed>>
     */
    private function buildCachePayload(int $limit): array
    {
        return $this->query($limit)
            ->map(
                static fn(Author $author): array => [
                    'id' => (int) $author->getKey(),

                    'name' => $author->name,
                    'name_bn' => $author->name_bn,
                    'slug' => $author->slug,

                    'bio' => $author->bio,
                    'bio_bn' => $author->bio_bn,

                    'photo' => $author->photo,

                    'published_products_count' => (int) $author->getAttribute(
                        'published_products_count'
                    ),

                    'popularity_score' => (float) $author->getAttribute(
                        'popularity_score'
                    ),
                ]
            )
            ->values()
            ->all();
    }

    /**
     * @return Collection<int, Author>
     */
    private function query(int $limit): Collection
    {
        $now = now();

        $activeStatus = ProductStatus::Active->value;

        /*
         * Number of currently published products belonging to author.
         */
        $publishedProductCount = DB::table('author_book')
            ->join(
                'products',
                'products.id',
                '=',
                'author_book.product_id'
            )
            ->whereColumn(
                'author_book.author_id',
                'authors.id'
            )
            ->whereNull('products.deleted_at')
            ->where(
                'products.status',
                $activeStatus
            )
            ->whereNotNull('products.published_at')
            ->where(
                'products.published_at',
                '<=',
                $now
            )
            ->selectRaw('COUNT(*)');

        /*
         * Combined popularity score of all published products
         * belonging to the author.
         */
        $popularityScore = DB::table('author_book')
            ->join(
                'products',
                'products.id',
                '=',
                'author_book.product_id'
            )
            ->leftJoin(
                'product_metrics',
                'product_metrics.product_id',
                '=',
                'products.id'
            )
            ->whereColumn(
                'author_book.author_id',
                'authors.id'
            )
            ->whereNull('products.deleted_at')
            ->where(
                'products.status',
                $activeStatus
            )
            ->whereNotNull('products.published_at')
            ->where(
                'products.published_at',
                '<=',
                $now
            )
            ->selectRaw(
                'COALESCE(SUM(product_metrics.popularity_score), 0)'
            );

        return Author::query()
            ->select([
                'authors.id',
                'authors.name',
                'authors.name_bn',
                'authors.slug',
                'authors.bio',
                'authors.bio_bn',
                'authors.photo',
            ])
            ->addSelect([
                'published_products_count' => $publishedProductCount,
                'popularity_score' => $popularityScore,
            ])
            ->where(
                'authors.is_active',
                true
            )
            ->whereHas(
                'products',
                static fn($query) => $query->published()
            )
            ->orderByDesc('popularity_score')
            ->orderByDesc('published_products_count')
            ->orderBy('authors.name')
            ->limit($limit)
            ->get();
    }

    private function isValidPayload(mixed $payload): bool
    {
        if (!is_array($payload)) {
            return false;
        }

        foreach ($payload as $author) {
            if (!is_array($author)) {
                return false;
            }

            if (
                !isset(
                $author['id'],
                $author['name'],
                $author['slug']
            )
            ) {
                return false;
            }
        }

        return true;
    }
}
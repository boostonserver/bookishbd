<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Author;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use RuntimeException;

final class AuthorSeeder extends Seeder
{
    private const TARGET_AUTHOR_COUNT = 60;

    public function run(): void
    {
        $this->createAuthors();

        $productIds = $this->publishedProductIds();

        /*
         * This makes AuthorSeeder safe to run by itself in a demo/local
         * environment. The ProductSeeder is idempotent and targets a fixed
         * published-product count instead of adding unlimited rows.
         */
        if ($productIds->isEmpty()) {
            $this->command?->warn(
                'No published products were found. Creating demo products first...'
            );

            $this->call(ProductSeeder::class);

            $productIds = $this->publishedProductIds();
        }

        if ($productIds->isEmpty()) {
            throw new RuntimeException(
                'AuthorSeeder could not find or create any published products. '
                .'Check ProductFactory and the products table.'
            );
        }

        $this->attachPublishedProducts($productIds);
        $this->clearPopularAuthorCache();

        $authorCount = Author::query()
            ->where('is_active', true)
            ->count();

        $linkedAuthorCount = Author::query()
            ->where('is_active', true)
            ->whereHas(
                'products',
                static fn ($query) => $query->published()
            )
            ->count();

        $this->command?->newLine();

        $this->command?->info(
            "Active authors: {$authorCount}"
        );

        $this->command?->info(
            "Authors connected to published books: {$linkedAuthorCount}"
        );

        $this->command?->info(
            'Popular-author cache cleared successfully.'
        );
    }

    private function createAuthors(): void
    {
        $existingCount = Author::query()
            ->whereNull('deleted_at')
            ->count();

        $required = max(
            0,
            self::TARGET_AUTHOR_COUNT - $existingCount
        );

        if ($required < 1) {
            $this->command?->info(
                'Author target already satisfied. Existing authors will be linked to books.'
            );

            return;
        }

        Author::factory()
            ->count($required)
            ->create();

        $this->command?->info(
            "{$required} demo authors created."
        );
    }

    /**
     * @return Collection<int, int>
     */
    private function publishedProductIds(): Collection
    {
        return Product::query()
            ->published()
            ->orderBy('id')
            ->pluck('id')
            ->map(static fn (mixed $id): int => (int) $id)
            ->values();
    }

    /**
     * @param Collection<int, int> $productIds
     */
    private function attachPublishedProducts(Collection $productIds): void
    {
        Author::query()
            ->where('is_active', true)
            ->orderBy('id')
            ->chunkById(
                100,
                function (Collection $authors) use ($productIds): void {
                    foreach ($authors as $author) {
                        /*
                         * Only skip authors that already have at least one
                         * PUBLISHED product. An author linked only to drafts
                         * must still receive a published book.
                         */
                        $hasPublishedBook = $author->products()
                            ->published()
                            ->exists();

                        if ($hasPublishedBook) {
                            continue;
                        }

                        $maximumBooks = min(
                            4,
                            $productIds->count()
                        );

                        $bookCount = fake()->numberBetween(
                            1,
                            max(1, $maximumBooks)
                        );

                        $selectedIds = $productIds
                            ->shuffle()
                            ->take($bookCount)
                            ->values();

                        $pivot = [];

                        foreach ($selectedIds as $index => $productId) {
                            $pivot[(int) $productId] = [
                                'position' => $index + 1,
                            ];
                        }

                        $author->products()->syncWithoutDetaching($pivot);
                    }
                }
            );

        $this->command?->info(
            'Published books attached to demo authors successfully.'
        );
    }

    private function clearPopularAuthorCache(): void
    {
        /*
         * Clear both the previous and current key versions so a stale
         * serialized author payload cannot keep the homepage empty.
         */
        foreach (['v1', 'v2'] as $version) {
            for ($limit = 1; $limit <= 12; $limit++) {
                Cache::forget(
                    "storefront:popular-authors:{$version}:{$limit}"
                );
            }
        }
    }
}

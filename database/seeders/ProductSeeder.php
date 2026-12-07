<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\ProductStatus;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductMetric;
use App\Services\Product\ProductPopularityService;
use App\Services\Product\ProductService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;

final class ProductSeeder extends Seeder
{
    private const TARGET_PUBLISHED_PRODUCTS = 80;

    public function run(): void
    {
        $categories = $this->seedCategories();

        $publishedCount = Product::query()
            ->published()
            ->count();

        $required = max(
            0,
            self::TARGET_PUBLISHED_PRODUCTS - $publishedCount
        );

        if ($required > 0) {
            for ($index = 0; $index < $required; $index++) {
                $product = Product::factory()->create([
                    'status' => ProductStatus::Active->value,
                    'published_at' => now()->subDays(
                        fake()->numberBetween(1, 540)
                    ),
                    'track_inventory' => true,
                    'stock_quantity' => fake()->numberBetween(5, 250),
                    'allow_backorder' => false,
                    'is_featured' => fake()->boolean(20),
                ]);

                if ($categories->isNotEmpty()) {
                    $category = $categories->random();

                    $product->categories()->syncWithoutDetaching([
                        (int) $category->getKey(),
                    ]);
                }
            }

            $this->command?->info(
                "{$required} published demo products created."
            );
        } else {
            $this->command?->info(
                'Published product target already satisfied.'
            );
        }

        $this->seedMetrics();

        app(ProductService::class)->clearCache();

        $this->command?->info(
            'Product demo data and popularity metrics are ready.'
        );
    }

    /**
     * Prefer the bookstore categories used by the project, but gracefully
     * fall back to any active categories. Products may still be created
     * without categories when the category table is empty.
     *
     * @return Collection<int, Category>
     */
    private function seedCategories(): Collection
    {
        $preferred = Category::query()
            ->where('is_active', true)
            ->whereIn('slug', [
                'islamic-books',
                'law',
                'human-rights',
                'law-and-justice',
            ])
            ->get();

        if ($preferred->isNotEmpty()) {
            return $preferred;
        }

        return Category::query()
            ->where('is_active', true)
            ->orderBy('id')
            ->limit(20)
            ->get();
    }

    private function seedMetrics(): void
    {
        $popularity = app(ProductPopularityService::class);

        Product::query()
            ->published()
            ->select(['id'])
            ->chunkById(
                100,
                function (Collection $products) use ($popularity): void {
                    foreach ($products as $product) {
                        /** @var ProductMetric $metric */
                        $metric = $product->metrics()->firstOrCreate(
                            [],
                            [
                                'views' => fake()->numberBetween(100, 25000),
                                'cart_adds' => fake()->numberBetween(5, 1800),
                                'wishlist_adds' => fake()->numberBetween(0, 900),
                                'orders' => fake()->numberBetween(1, 850),
                                'sold_quantity' => fake()->numberBetween(1, 1500),
                                'rating_average' => fake()->randomFloat(2, 3.20, 5.00),
                                'rating_count' => fake()->numberBetween(1, 700),
                                'popularity_score' => 0,
                            ]
                        );

                        /*
                         * When metrics already exist, keep the accumulated
                         * counters instead of overwriting production-like data.
                         */
                        $popularity->update($metric);
                    }
                }
            );
    }
}

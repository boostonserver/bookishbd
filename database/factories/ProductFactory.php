<?php

namespace Database\Factories;

use App\Enums\ProductStatus;
use App\Enums\ProductType;
use App\Models\Category;
use App\Models\Product;
use App\Services\Product\ProductPopularityService;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        $name = fake()->unique()->words(fake()->numberBetween(2, 5), true);
        $price = fake()->randomFloat(2, 100, 50_000);
        $active = fake()->boolean(75);

        return [
            'public_id' => Str::ulid()->toBase32(),
            'name' => Str::title($name),
            'slug' => fake()->unique()->slug(3),
            'sku' => 'SKU-'.fake()->unique()->bothify('????-#####'),
            'type' => ProductType::Simple->value,
            'status' => $active
                ? ProductStatus::Active->value
                : ProductStatus::Draft->value,
            'currency' => 'BDT',
            'price' => $price,
            'compare_at_price' => fake()->boolean(35)
                ? round($price * fake()->randomFloat(2, 1.05, 1.40), 2)
                : null,
            'cost_price' => round($price * fake()->randomFloat(2, 0.45, 0.80), 2),
            'short_description' => fake()->sentence(18),
            'description' => fake()->paragraphs(3, true),
            'track_inventory' => true,
            'stock_quantity' => fake()->numberBetween(0, 500),
            'low_stock_threshold' => 5,
            'allow_backorder' => false,
            'weight_grams' => fake()->numberBetween(100, 5000),
            'is_featured' => fake()->boolean(15),
            'sort_order' => 0,
            'meta_title' => null,
            'meta_description' => null,
            'published_at' => $active
                ? now()->subDays(fake()->numberBetween(0, 90))
                : null,
        ];
    }

    public function category(Category $category): static
    {
        return $this->afterCreating(function (Product $product) use ($category) {
            $product->categories()->syncWithoutDetaching([$category->id]);
        });
    }

    public function active(): static
    {
        return $this->state(fn (): array => [
            'status' => ProductStatus::Active->value,
            'published_at' => now(),
        ]);
    }

    public function draft(): static
    {
        return $this->state(fn (): array => [
            'status' => ProductStatus::Draft->value,
            'published_at' => null,
        ]);
    }

    public function outOfStock(): static
    {
        return $this->state(fn (): array => [
            'track_inventory' => true,
            'stock_quantity' => 0,
            'allow_backorder' => false,
        ]);
    }

    public function configure(): static
    {
        return $this->afterCreating(function (Product $product) {
            $this->addProductImage($product);
            $this->addProductMetrix($product);
        });
    }

    /**
     * Summary of addProductMetrix
     *
     * @param  mixed  $product
     * @return void
     */
    private function addProductMetrix($product)
    {
        if ($product->metrics()->exists()) {
            return;
        }

        $views = fake()->numberBetween(500, 50000);

        // Conversion rates
        $cartAdds = (int) ($views * fake()->randomFloat(2, 0.03, 0.15));
        $wishlistAdds = (int) ($views * fake()->randomFloat(2, 0.01, 0.08));

        // Orders are usually a percentage of cart additions
        $orders = fake()->numberBetween(
            max(1, (int) ($cartAdds * 0.2)),
            max(2, (int) ($cartAdds * 0.7))
        );

        // Some orders contain multiple items
        $soldQuantity = $orders * fake()->numberBetween(1, 4);

        $ratingCount = fake()->numberBetween(0, max(1, $orders));
        $ratingAverage = $ratingCount > 0
            ? fake()->randomFloat(1, 3.5, 5)
            : 0;

        $metric = $product->metrics()->create([
            'views' => $views,
            'cart_adds' => $cartAdds,
            'wishlist_adds' => $wishlistAdds,
            'orders' => $orders,
            'sold_quantity' => $soldQuantity,
            'rating_average' => $ratingAverage,
            'rating_count' => $ratingCount,
            'popularity_score' => 0,
        ]);

        // Calculate score using your service
        app(ProductPopularityService::class)
            ->update($metric);
    }

    /**
     * Summary of addProductImage
     *
     * @param  mixed  $product
     * @return void
     */
    private function addProductImage($product)
    {
        if ($product->images()->exists()) {
            return;
        }

        dispatch(function () use ($product) {
            $response = Http::get('https://picsum.photos/800');

            if (! $response->successful()) {
                return;
            }

            $filename = 'products/'.Str::uuid().'.jpg';

            Storage::disk('public')->put($filename, $response->body());

            $product->images()->create([
                'disk' => 'public',
                'path' => $filename,
                'is_primary' => true,
            ]);
        });
    }
}

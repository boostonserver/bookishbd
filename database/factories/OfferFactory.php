<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\DiscountMethod;
use App\Enums\OfferKind;
use App\Enums\OfferStatus;
use App\Models\Offer;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * Scalar offer factory.
 *
 * Relationship rules (products/categories/combo items) are intentionally
 * handled by OfferSeeder / OfferService so the application's business
 * validation remains authoritative.
 *
 * @extends Factory<Offer>
 */
final class OfferFactory extends Factory
{
    protected $model = Offer::class;

    public function definition(): array
    {
        $name = fake()->randomElement([
            'Reader Choice Discount',
            'Book Lovers Special',
            'Weekend Reading Deal',
            'Monthly Book Fair',
            'Featured Books Offer',
            'Knowledge Festival',
            'Premium Reader Savings',
            'Limited Time Book Deal',
            'Bestseller Savings',
            'Library Builder Offer',
            'Smart Reader Campaign',
            'Seasonal Reading Sale',
        ]).' '.fake()->unique()->numerify('###');

        return [
            'name' => $name,
            'slug' => Str::slug($name),
            'kind' => OfferKind::SpecialDiscount->value,
            'status' => OfferStatus::Active->value,
            'discount_method' => DiscountMethod::Percentage->value,
            'discount_value' => fake()->randomElement([5, 8, 10, 12, 15, 18, 20]),
            'currency' => 'BDT',
            'minimum_subtotal' => null,
            'minimum_quantity' => 1,
            'maximum_discount' => fake()->randomElement([null, 300, 500, 750]),
            'applies_to_sale_products' => true,
            'badge_text' => fake()->randomElement([
                'SPECIAL',
                'SAVE MORE',
                'LIMITED',
                'POPULAR',
                'BOOK DEAL',
            ]),
            'description' => fake()->sentence(16),
            'priority' => fake()->numberBetween(10, 100),
            'is_featured' => fake()->boolean(35),
            'usage_limit' => fake()->randomElement([null, 100, 250, 500, 1000]),
            'per_customer_limit' => fake()->randomElement([1, 2, 3, 5]),
            'starts_at' => now()->subDays(fake()->numberBetween(1, 7)),
            'ends_at' => now()->addDays(fake()->numberBetween(14, 60)),
        ];
    }

    public function active(): static
    {
        return $this->state(fn (): array => [
            'status' => OfferStatus::Active->value,
            'starts_at' => now()->subDay(),
            'ends_at' => now()->addDays(fake()->numberBetween(14, 45)),
        ]);
    }

    public function featured(): static
    {
        return $this->state(fn (): array => [
            'is_featured' => true,
            'priority' => fake()->numberBetween(80, 150),
        ]);
    }

    public function specialDiscount(): static
    {
        return $this->state(fn (): array => [
            'kind' => OfferKind::SpecialDiscount->value,
            'discount_method' => DiscountMethod::Percentage->value,
            'discount_value' => fake()->randomElement([5, 8, 10, 12, 15, 18, 20, 25]),
            'minimum_quantity' => 1,
        ]);
    }

    public function combo(): static
    {
        return $this->state(fn (): array => [
            'kind' => OfferKind::Combo->value,
            'discount_method' => DiscountMethod::Percentage->value,
            'discount_value' => fake()->randomElement([8, 10, 12, 15, 18, 20]),
            'minimum_subtotal' => null,
            'minimum_quantity' => 1,
            'maximum_discount' => null,
        ]);
    }

    public function percentage(float $percentage = 10): static
    {
        return $this->state(fn (): array => [
            'discount_method' => DiscountMethod::Percentage->value,
            'discount_value' => $percentage,
        ]);
    }

    public function fixedAmount(float $amount = 100): static
    {
        return $this->state(fn (): array => [
            'discount_method' => DiscountMethod::FixedAmount->value,
            'discount_value' => $amount,
        ]);
    }

    public function fixedPrice(float $price): static
    {
        return $this->state(fn (): array => [
            'discount_method' => DiscountMethod::FixedPrice->value,
            'discount_value' => $price,
            'maximum_discount' => null,
        ]);
    }

    public function forCurrency(string $currency): static
    {
        return $this->state(fn (): array => [
            'currency' => strtoupper($currency),
        ]);
    }
}

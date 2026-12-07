<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Category>
 */
class CategoryFactory extends Factory
{
    protected $model = Category::class;

    public function definition(): array
    {
        $name = fake()->unique()->words(2, true);

        return [
            'parent_id' => null,
            'name' => Str::title($name),
            'slug' => Str::slug($name).'-'.fake()->unique()->numberBetween(100, 99999),
            'description' => fake()->optional(0.8)->paragraph(),
            'image' => null,
            'is_active' => fake()->boolean(90),
            'is_featured' => fake()->boolean(25),
            'sort_order' => fake()->numberBetween(0, 100),
            'meta_title' => fake()->optional(0.6)->sentence(5),
            'meta_description' => fake()->optional(0.6)->sentence(12),
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn (): array => ['is_active' => false]);
    }

    public function featured(): static
    {
        return $this->state(fn (): array => ['is_featured' => true]);
    }
}

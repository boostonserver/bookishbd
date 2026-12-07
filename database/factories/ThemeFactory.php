<?php

namespace Database\Factories;

use App\Models\Theme;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Theme>
 */
class ThemeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => Str::title(fake()->unique()->word()),
            'slug' => fake()->unique()->slug(),
            'active' => false,

            'settings' => [
                'logo' => 'logo.png',
                'favicon' => 'favicon.ico',
                'primary' => '#1A73E8',
                'secondary' => '#FF5722',
                'font' => 'Inter',
                'layout' => 'default',
            ],
        ];
    }

    public function default(): static
    {
        return $this->state(fn () => [
            'name' => 'Default',
            'slug' => 'default',
            'active' => true,
            'settings' => [
                'logo' => 'logo.png',
                'favicon' => 'favicon.ico',
                'primary' => '#1A73E8',
                'secondary' => '#FF5722',
                'font' => 'Inter',
                'layout' => 'default',
            ],
        ]);
    }
}

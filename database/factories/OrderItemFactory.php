<?php

namespace Database\Factories;

use App\Models\OrderItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<OrderItem> */
class OrderItemFactory extends Factory
{
    protected $model = OrderItem::class;

    public function definition(): array
    {
        $quantity = $this->faker->numberBetween(1, 3);
        $unitPrice = $this->faker->numberBetween(100, 2000);

        return [
            'product_id' => null,
            'product_public_id' => null,
            'sku' => strtoupper($this->faker->bothify('SKU-####??')),
            'name' => $this->faker->words(3, true),
            'product_type' => 'simple',
            'unit_price' => number_format($unitPrice, 2, '.', ''),
            'compare_at_price' => null,
            'cost_price' => null,
            'quantity' => $quantity,
            'discount_total' => '0.00',
            'tax_total' => '0.00',
            'line_total' => number_format($unitPrice * $quantity, 2, '.', ''),
            'track_inventory' => true,
            'allow_backorder' => false,
            'weight_grams' => null,
            'product_snapshot' => [],
        ];
    }
}

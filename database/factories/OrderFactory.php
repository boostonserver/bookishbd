<?php

namespace Database\Factories;

use App\Enums\FulfillmentStatus;
use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Models\Customer;
use App\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<Order> */
class OrderFactory extends Factory
{
    protected $model = Order::class;

    public function definition(): array
    {
        $publicId = (string) Str::ulid();
        $subtotal = $this->faker->numberBetween(300, 5000);
        $shipping = $this->faker->randomElement([60, 120]);

        return [
            'public_id' => $publicId,
            'order_number' => 'BB-'.now()->format('ymd').'-'.strtoupper(substr($publicId, -8)),
            'idempotency_key' => (string) Str::uuid(),
            'request_fingerprint' => hash('sha256', Str::random(64)),
            'access_token' => hash('sha256', Str::random(80)),
            'customer_id' => Customer::inRandomOrder()->value('id'),
            'status' => OrderStatus::Pending,
            'payment_status' => PaymentStatus::Unpaid,
            'fulfillment_status' => FulfillmentStatus::Unfulfilled,
            'source' => 'web',
            'currency' => 'BDT',
            'subtotal' => number_format($subtotal, 2, '.', ''),
            'discount_total' => '0.00',
            'shipping_total' => number_format($shipping, 2, '.', ''),
            'tax_total' => '0.00',
            'grand_total' => number_format($subtotal + $shipping, 2, '.', ''),
            'item_count' => 1,
            'customer_name' => $this->faker->name(),
            'customer_email' => $this->faker->optional()->safeEmail(),
            'customer_phone' => '01'.$this->faker->numberBetween(3, 9).$this->faker->numerify('########'),
            'shipping_address_line_1' => $this->faker->streetAddress(),
            'shipping_address_line_2' => null,
            'shipping_area' => $this->faker->city(),
            'shipping_district' => $this->faker->randomElement(['Dhaka', 'Chattogram', 'Rajshahi', 'Sylhet']),
            'shipping_postcode' => $this->faker->postcode(),
            'shipping_country' => 'BD',
            'shipping_method' => 'standard',
            'payment_method' => $this->faker->randomElement(PaymentMethod::cases()),
            'placed_at' => $this->faker->dateTimeBetween('-6 months'),
        ];
    }

    public function confirmed(): static
    {
        return $this->state(fn () => ['status' => OrderStatus::Confirmed, 'confirmed_at' => now()]);
    }

    public function shipped(): static
    {
        return $this->state(fn () => [
            'status' => OrderStatus::Shipped,
            'fulfillment_status' => FulfillmentStatus::Processing,
            'courier_name' => 'Steadfast Courier',
            'tracking_code' => 'STEAD-'.$this->faker->numerify('######'),
            'shipped_at' => now(),
        ]);
    }

    public function delivered(): static
    {
        return $this->state(fn () => [
            'status' => OrderStatus::Delivered,
            'payment_status' => PaymentStatus::Paid,
            'fulfillment_status' => FulfillmentStatus::Fulfilled,
            'delivered_at' => now(),
        ]);
    }
}

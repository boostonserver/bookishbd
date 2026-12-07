<?php

namespace Tests\Feature\Checkout;

use App\Enums\PaymentMethod;
use App\Enums\ProductStatus;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class CreateOrderTest extends TestCase
{
    use RefreshDatabase;

    public function test_checkout_creates_one_order_and_decrements_stock_once(): void
    {
        $product = Product::query()->create([
            'public_id' => (string) Str::ulid(),
            'name' => 'Scalable Laravel Book',
            'slug' => 'scalable-laravel-book',
            'sku' => 'BOOK-001',
            'status' => ProductStatus::Active,
            'currency' => 'BDT',
            'price' => '380.00',
            'track_inventory' => true,
            'stock_quantity' => 10,
            'allow_backorder' => false,
            'published_at' => now()->subMinute(),
        ]);

        $key = (string) Str::uuid();
        $payload = [
            'idempotency_key' => $key,
            'items' => [['product_id' => $product->id, 'quantity' => 2]],
            'customer' => ['name' => 'Sohan', 'email' => 'sohan@example.com', 'phone' => '01712345678'],
            'shipping' => ['district' => 'Dhaka', 'area' => 'Dhanmondi', 'address_line_1' => 'House 12, Road 4'],
            'payment_method' => PaymentMethod::CashOnDelivery->value,
            'coupon_code' => 'FLASH15',
        ];

        $first = $this->postJson(route('checkout.store'), $payload)->assertCreated();
        $second = $this->postJson(route('checkout.store'), $payload)->assertCreated();

        $this->assertSame($first->json('data.order_number'), $second->json('data.order_number'));
        $this->assertDatabaseCount('orders', 1);
        $this->assertDatabaseCount('order_items', 1);
        $this->assertDatabaseCount('inventory_movements', 1);
        $this->assertDatabaseCount('order_payments', 1);
        $this->assertSame(8, $product->refresh()->stock_quantity);
        $this->assertSame('706.00', Order::query()->firstOrFail()->grand_total); // 760 - 114 + 60


        $changedPayload = $payload;
        $changedPayload['items'][0]['quantity'] = 3;
        $this->postJson(route('checkout.store'), $changedPayload)
            ->assertUnprocessable()
            ->assertJsonValidationErrors('idempotency_key');
        $this->assertSame(8, $product->refresh()->stock_quantity);
    }
}

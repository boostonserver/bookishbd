<?php

namespace Tests\Feature\Storefront;

use App\Enums\ProductStatus;
use App\Enums\ProductType;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class CartApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_published_product_can_be_added_and_returned_from_the_cart(): void
    {
        $product = $this->product(stock: 5);

        $this->postJson(route('cart.items.store'), [
            'product_id' => (string) $product->id,
            'quantity' => 2,
        ])->assertCreated()
            ->assertJsonPath('cart_count', 2)
            ->assertJsonPath('cart.items.0.id', $product->id)
            ->assertJsonPath('cart.items.0.quantity', 2)
            ->assertJsonPath('cart.can_checkout', true);

        $this->getJson(route('cart.items.index'))
            ->assertOk()
            ->assertJsonPath('cart.count', 2);
    }

    public function test_quantity_cannot_exceed_available_inventory(): void
    {
        $product = $this->product(stock: 2);

        $this->postJson(route('cart.items.store'), [
            'product_id' => (string) $product->id,
            'quantity' => 3,
        ])->assertUnprocessable()
            ->assertJsonValidationErrors('quantity');
    }

    public function test_an_item_can_be_updated_and_removed(): void
    {
        $product = $this->product(stock: 10);
        $this->withSession(['cart.items' => [$product->id => 1]]);

        $this->patchJson(route('cart.items.update', $product->id), [
            'quantity' => 4,
        ])->assertOk()->assertJsonPath('cart.count', 4);

        $this->deleteJson(route('cart.items.destroy', $product->id))
            ->assertOk()
            ->assertJsonPath('cart.is_empty', true)
            ->assertJsonPath('cart.count', 0);
    }

    private function product(int $stock): Product
    {
        return Product::query()->create([
            'name' => 'Test Book',
            'slug' => 'test-book-'.str()->random(8),
            'sku' => 'TEST-'.str()->upper(str()->random(6)),
            'type' => ProductType::cases()[0],
            'status' => ProductStatus::Active,
            'currency' => config('orders.currency', 'BDT'),
            'price' => '300.00',
            'track_inventory' => true,
            'stock_quantity' => $stock,
            'low_stock_threshold' => 2,
            'allow_backorder' => false,
            'is_featured' => false,
            'sort_order' => 0,
            'published_at' => now()->subMinute(),
            'version' => 1,
        ]);
    }
}

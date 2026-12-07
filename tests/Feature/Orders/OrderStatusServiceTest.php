<?php

namespace Tests\Feature\Orders;

use App\Enums\OrderStatus;
use App\Enums\ProductStatus;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Str;
use App\Services\Orders\OrderStatusService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderStatusServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_status_service_records_a_transition(): void
    {
        $order = Order::factory()->create(['status' => OrderStatus::Pending]);

        $updated = app(OrderStatusService::class)->change($order, OrderStatus::Confirmed, note: 'Verified by phone.');

        $this->assertSame(OrderStatus::Confirmed, $updated->status);
        $this->assertDatabaseHas('order_status_histories', [
            'order_id' => $order->id,
            'from_status' => 'pending',
            'to_status' => 'confirmed',
            'note' => 'Verified by phone.',
        ]);
    }

    public function test_cancellation_releases_inventory_once(): void
    {
        $product = Product::query()->create([
            'public_id' => (string) Str::ulid(),
            'name' => 'Inventory Product',
            'slug' => 'inventory-product',
            'sku' => 'INV-001',
            'status' => ProductStatus::Active,
            'currency' => 'BDT',
            'price' => '100.00',
            'track_inventory' => true,
            'stock_quantity' => 8,
            'allow_backorder' => false,
            'published_at' => now()->subMinute(),
        ]);
        $order = Order::factory()->create(['status' => OrderStatus::Pending]);
        $order->items()->create([
            'product_id' => $product->id,
            'product_public_id' => $product->public_id,
            'sku' => $product->sku,
            'name' => $product->name,
            'product_type' => 'simple',
            'unit_price' => '100.00',
            'quantity' => 2,
            'line_total' => '200.00',
            'track_inventory' => true,
            'allow_backorder' => false,
        ]);

        $service = app(OrderStatusService::class);
        $service->change($order, OrderStatus::Cancelled, note: 'Customer requested cancellation.');
        $service->change($order->refresh(), OrderStatus::Cancelled);

        $this->assertSame(10, $product->refresh()->stock_quantity);
        $this->assertDatabaseCount('inventory_movements', 1);
    }

}

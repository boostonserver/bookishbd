<?php

namespace Database\Seeders;

use App\Enums\FulfillmentStatus;
use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Models\Product;
use App\Support\Money;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $products = Product::query()->published()->limit(100)->get();

        if ($products->isEmpty()) {
            $this->command?->warn('OrderSeeder skipped: create active published products first.');

            return;
        }

        Order::factory()->count(200)->create()->each(function (Order $order) use ($products): void {
            $roll = random_int(1, 100);
            if ($roll <= 15) {
                $order->forceFill([
                    'status' => OrderStatus::Delivered,
                    'payment_status' => PaymentStatus::Paid,
                    'fulfillment_status' => FulfillmentStatus::Fulfilled,
                    'confirmed_at' => $order->placed_at,
                    'shipped_at' => $order->placed_at?->addDay(),
                    'delivered_at' => $order->placed_at?->addDays(3),
                ])->save();
            } elseif ($roll <= 35) {
                $order->forceFill([
                    'status' => OrderStatus::Shipped,
                    'payment_status' => $order->payment_method === PaymentMethod::CashOnDelivery ? PaymentStatus::Unpaid : PaymentStatus::Paid,
                    'fulfillment_status' => FulfillmentStatus::Processing,
                    'confirmed_at' => $order->placed_at,
                    'shipped_at' => $order->placed_at?->addDay(),
                    'courier_name' => 'Steadfast Courier',
                    'tracking_code' => 'STEAD-'.random_int(100000, 999999),
                ])->save();
            } elseif ($roll <= 60) {
                $order->forceFill([
                    'status' => OrderStatus::Confirmed,
                    'confirmed_at' => $order->placed_at?->addHour(),
                ])->save();
            }

            $selected = $products->random(min(random_int(1, 3), $products->count()));
            $subtotalMinor = 0;
            $itemCount = 0;

            foreach ($selected as $product) {
                $quantity = random_int(1, 3);
                $unitMinor = Money::toMinor($product->price);
                $lineMinor = $unitMinor * $quantity;
                $subtotalMinor += $lineMinor;
                $itemCount += $quantity;

                $order->items()->create([
                    'product_id' => $product->id,
                    'product_public_id' => $product->public_id,
                    'sku' => $product->sku,
                    'name' => $product->name,
                    'product_type' => $product->type->value ?? (string) $product->type,
                    'unit_price' => Money::fromMinor($unitMinor),
                    'compare_at_price' => $product->compare_at_price,
                    'cost_price' => $product->cost_price,
                    'quantity' => $quantity,
                    'discount_total' => '0.00',
                    'tax_total' => '0.00',
                    'line_total' => Money::fromMinor($lineMinor),
                    'track_inventory' => $product->track_inventory,
                    'allow_backorder' => $product->allow_backorder,
                    'weight_grams' => $product->weight_grams,
                    'product_snapshot' => ['slug' => $product->slug],
                ]);
            }

            $shippingMinor = Money::toMinor($order->shipping_total);
            $order->forceFill([
                'subtotal' => Money::fromMinor($subtotalMinor),
                'grand_total' => Money::fromMinor($subtotalMinor + $shippingMinor),
                'item_count' => $itemCount,
            ])->save();

            $order->payments()->create([
                'public_id' => (string) Str::ulid(),
                'provider' => $order->payment_method->value,
                'method' => $order->payment_method->value,
                'status' => $order->payment_status,
                'currency' => $order->currency,
                'amount' => $order->grand_total,
                'paid_at' => $order->payment_status === PaymentStatus::Paid ? $order->delivered_at ?? $order->shipped_at : null,
            ]);

            OrderStatusHistory::query()->create([
                'order_id' => $order->id,
                'from_status' => null,
                'to_status' => $order->status ?? OrderStatus::Pending,
                'note' => 'Seeded order.',
                'is_customer_visible' => true,
            ]);
        });
    }
}

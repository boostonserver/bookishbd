<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\DeliveryRate;
use Illuminate\Database\Seeder;

final class DeliveryRateSeeder extends Seeder
{
    public function run(): void
    {
        DeliveryRate::query()->firstOrCreate(
            ['name' => 'Inside Dhaka'],
            [
                'district' => 'Dhaka',
                'charge' => config('orders.shipping.inside_dhaka', '60.00'),
                'free_shipping_threshold' => null,
                'priority' => 10,
                'is_default' => false,
                'is_active' => true,
            ],
        );

        DeliveryRate::query()->firstOrCreate(
            ['name' => 'Outside Dhaka'],
            [
                'district' => null,
                'charge' => config('orders.shipping.outside_dhaka', '120.00'),
                'free_shipping_threshold' => null,
                'priority' => 100,
                'is_default' => true,
                'is_active' => true,
            ],
        );
    }
}

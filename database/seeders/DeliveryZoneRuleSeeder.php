<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\DeliveryZoneRule;
use Illuminate\Database\Seeder;

final class DeliveryZoneRuleSeeder extends Seeder
{
    public function run(): void
    {
        $subAreas = [
            'savar', 'সাভার',
            'gazipur', 'গাজীপুর',
            'keraniganj', 'কেরানীগঞ্জ',
            'tongi', 'টঙ্গী',
            'narayanganj', 'নারায়ণগঞ্জ',
            'dhamrai', 'ধামরাই',
            'ashulia', 'আশুলিয়া',
        ];

        $rules = [
            [
                'zone_code' => 'inside_dhaka',
                'zone_name' => 'Inside Dhaka (ঢাকা সিটি)',
                'shipping_method' => 'home_delivery',
                'method_name' => 'হোম ডেলিভারি (Cash on Delivery)',
                'base_weight_grams' => 1000,
                'base_charge' => 80.00,
                'incremental_charge_per_kg' => 20.00,
                'sub_areas' => null,
                'sort_order' => 1,
            ],
            [
                'zone_code' => 'inside_dhaka',
                'zone_name' => 'Inside Dhaka (ঢাকা সিটি)',
                'shipping_method' => 'courier_sundarban',
                'method_name' => 'সুন্দরবন কুরিয়ার (Branch/Pickup)',
                'base_weight_grams' => 1000,
                'base_charge' => 50.00,
                'incremental_charge_per_kg' => 15.00,
                'sub_areas' => null,
                'sort_order' => 2,
            ],
            [
                'zone_code' => 'dhaka_sub_area',
                'zone_name' => 'Dhaka Sub Area (সাভার, গাজীপুর, কেরানীগঞ্জ ইত্যাদি)',
                'shipping_method' => 'home_delivery',
                'method_name' => 'হোম ডেলিভারি (Cash on Delivery)',
                'base_weight_grams' => 1000,
                'base_charge' => 100.00,
                'incremental_charge_per_kg' => 20.00,
                'sub_areas' => $subAreas,
                'sort_order' => 3,
            ],
            [
                'zone_code' => 'dhaka_sub_area',
                'zone_name' => 'Dhaka Sub Area (সাভার, গাজীপুর, কেরানীগঞ্জ ইত্যাদি)',
                'shipping_method' => 'courier_sundarban',
                'method_name' => 'সুন্দরবন কুরিয়ার (Branch/Pickup)',
                'base_weight_grams' => 1000,
                'base_charge' => 60.00,
                'incremental_charge_per_kg' => 15.00,
                'sub_areas' => $subAreas,
                'sort_order' => 4,
            ],
            [
                'zone_code' => 'outside_dhaka',
                'zone_name' => 'Outside Dhaka (ঢাকার বাইরে সারা বাংলাদেশ)',
                'shipping_method' => 'home_delivery',
                'method_name' => 'হোম ডেলিভারি (Cash on Delivery)',
                'base_weight_grams' => 1000,
                'base_charge' => 120.00,
                'incremental_charge_per_kg' => 20.00,
                'sub_areas' => null,
                'sort_order' => 5,
            ],
            [
                'zone_code' => 'outside_dhaka',
                'zone_name' => 'Outside Dhaka (ঢাকার বাইরে সারা বাংলাদেশ)',
                'shipping_method' => 'courier_sundarban',
                'method_name' => 'সুন্দরবন কুরিয়ার (Branch/Pickup)',
                'base_weight_grams' => 1000,
                'base_charge' => 60.00,
                'incremental_charge_per_kg' => 15.00,
                'sub_areas' => null,
                'sort_order' => 6,
            ],
        ];

        foreach ($rules as $data) {
            DeliveryZoneRule::updateOrCreate(
                [
                    'zone_code' => $data['zone_code'],
                    'shipping_method' => $data['shipping_method'],
                ],
                $data
            );
        }
    }
}

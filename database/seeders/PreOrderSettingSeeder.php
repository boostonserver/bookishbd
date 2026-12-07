<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Services\SettingService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

final class PreOrderSettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            [
                'key' => 'preorder_enabled',
                'value' => '1',
                'type' => 'boolean',
                'group' => 'preorder',
                'properties' => [
                    'label' => 'Enable Pre-Order System',
                    'input' => 'switch',
                    'validation' => 'required|boolean',
                    'description' => 'Globally allow products with active pre-order configurations to accept reservations.',
                ],
                'is_public' => true,
            ],
            [
                'key' => 'preorder_default_customer_limit',
                'value' => '5',
                'type' => 'integer',
                'group' => 'preorder',
                'properties' => [
                    'label' => 'Default Customer Purchase Limit',
                    'input' => 'number',
                    'validation' => 'nullable|integer|min:0|max:100',
                    'description' => 'Used when a product does not define its own customer limit. 0 means no additional default limit.',
                ],
                'is_public' => false,
            ],
            [
                'key' => 'preorder_default_advance_fixed',
                'value' => '0.00',
                'type' => 'decimal',
                'group' => 'preorder',
                'properties' => [
                    'label' => 'Default Fixed Advance',
                    'input' => 'number',
                    'validation' => 'nullable|numeric|min:0|max:99999999.99',
                ],
                'is_public' => false,
            ],
            [
                'key' => 'preorder_default_advance_percentage',
                'value' => '20',
                'type' => 'decimal',
                'group' => 'preorder',
                'properties' => [
                    'label' => 'Default Advance Percentage',
                    'input' => 'number',
                    'validation' => 'nullable|numeric|min:0|max:100',
                ],
                'is_public' => false,
            ],
            [
                'key' => 'preorder_default_delivery_charge',
                'value' => '0.00',
                'type' => 'decimal',
                'group' => 'preorder',
                'properties' => [
                    'label' => 'Default Required Pre-Order Delivery Charge',
                    'input' => 'number',
                    'validation' => 'nullable|numeric|min:0|max:99999999.99',
                    'description' => 'Charged once per pre-order line when no product-specific delivery charge is configured.',
                ],
                'is_public' => false,
            ],
        ];

        $now = now();

        foreach ($settings as $setting) {
            $attributes = [
                'group' => $setting['group'],
                'key' => $setting['key'],
            ];

            $existing = DB::table('settings')->where($attributes)->first();

            if ($existing !== null) {
                // Preserve administrator-managed values on repeat deployments.
                if ($existing->deleted_at !== null) {
                    DB::table('settings')->where($attributes)->update([
                        'deleted_at' => null,
                        'updated_at' => $now,
                    ]);
                }

                continue;
            }

            DB::table('settings')->insert([
                ...$attributes,
                'value' => $setting['value'],
                'type' => $setting['type'],
                'properties' => json_encode(
                    $setting['properties'],
                    JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE
                ),
                'is_public' => $setting['is_public'],
                'created_at' => $now,
                'updated_at' => $now,
                'deleted_at' => null,
            ]);
        }

        app(SettingService::class)->clearCache();

        $this->command?->info('Pre-order settings are present; existing administrator values were preserved.');
    }
}

<?php

declare(strict_types=1);

use App\Services\SettingService;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $now = now();

        $settings = [
            [
                'key' => 'payment_cod_enabled',
                'value' => '1',
                'type' => 'boolean',
                'properties' => [
                    'label' => 'Cash on Delivery (COD)',
                    'input' => 'switch',
                    'description' => 'Allow customers to pay cash upon delivery for eligible orders.',
                ],
            ],
            [
                'key' => 'payment_cod_note',
                'value' => 'পণ্য হাতে পেয়ে ডেলিভারিম্যানের কাছে নগদ অর্থ পরিশোধ করুন।',
                'type' => 'string',
                'properties' => [
                    'label' => 'COD Instructions',
                    'input' => 'textarea',
                ],
            ],
            [
                'key' => 'payment_bkash_merchant_enabled',
                'value' => '0',
                'type' => 'boolean',
                'properties' => [
                    'label' => 'bKash Merchant API Enabled',
                    'input' => 'switch',
                ],
            ],
            [
                'key' => 'payment_bkash_merchant_sandbox',
                'value' => '1',
                'type' => 'boolean',
                'properties' => [
                    'label' => 'bKash Sandbox Mode',
                    'input' => 'switch',
                ],
            ],
            [
                'key' => 'payment_bkash_merchant_app_key',
                'value' => '',
                'type' => 'string',
                'properties' => [
                    'label' => 'bKash App Key',
                    'input' => 'text',
                ],
            ],
            [
                'key' => 'payment_bkash_merchant_app_secret',
                'value' => '',
                'type' => 'string',
                'properties' => [
                    'label' => 'bKash App Secret',
                    'input' => 'password',
                ],
            ],
            [
                'key' => 'payment_bkash_merchant_username',
                'value' => '',
                'type' => 'string',
                'properties' => [
                    'label' => 'bKash Username',
                    'input' => 'text',
                ],
            ],
            [
                'key' => 'payment_bkash_merchant_password',
                'value' => '',
                'type' => 'string',
                'properties' => [
                    'label' => 'bKash Password',
                    'input' => 'password',
                ],
            ],
            [
                'key' => 'payment_bkash_merchant_auto_confirm',
                'value' => '1',
                'type' => 'boolean',
                'properties' => [
                    'label' => 'Auto Confirm Paid Orders',
                    'input' => 'switch',
                ],
            ],
            [
                'key' => 'payment_bkash_personal_enabled',
                'value' => '0',
                'type' => 'boolean',
                'properties' => [
                    'label' => 'bKash Personal Enabled',
                    'input' => 'switch',
                ],
            ],
            [
                'key' => 'payment_bkash_personal_number',
                'value' => '',
                'type' => 'string',
                'properties' => [
                    'label' => 'bKash Personal Number',
                    'input' => 'text',
                ],
            ],
            [
                'key' => 'payment_bkash_personal_account_type',
                'value' => 'personal',
                'type' => 'string',
                'properties' => [
                    'label' => 'bKash Account Type',
                    'input' => 'select',
                    'options' => [
                        'personal' => 'Personal (Send Money)',
                        'agent' => 'Agent (Cash Out)',
                    ],
                ],
            ],
            [
                'key' => 'payment_bkash_personal_qr',
                'value' => null,
                'type' => 'image',
                'properties' => [
                    'label' => 'bKash QR Code',
                    'input' => 'file',
                ],
            ],
            [
                'key' => 'payment_bkash_personal_require_proof',
                'value' => '0',
                'type' => 'boolean',
                'properties' => [
                    'label' => 'Require Payment Screenshot',
                    'input' => 'switch',
                ],
            ],
            [
                'key' => 'payment_bkash_personal_instructions',
                'value' => 'নিচের বিকাশ নম্বরে "Send Money" করে আপনার বিকাশ নম্বর ও Transaction ID (TrxID) লিখে অর্ডার নিশ্চিত করুন।',
                'type' => 'string',
                'properties' => [
                    'label' => 'bKash Personal Instructions',
                    'input' => 'textarea',
                ],
            ],
            [
                'key' => 'payment_bank_transfer_enabled',
                'value' => '0',
                'type' => 'boolean',
                'properties' => [
                    'label' => 'Bank Transfer Enabled',
                    'input' => 'switch',
                ],
            ],
            [
                'key' => 'payment_bank_accounts',
                'value' => '[]',
                'type' => 'json',
                'properties' => [
                    'label' => 'Bank Accounts List',
                    'input' => 'textarea',
                ],
            ],
            [
                'key' => 'payment_bank_transfer_require_proof',
                'value' => '0',
                'type' => 'boolean',
                'properties' => [
                    'label' => 'Always Require Bank Slip / Screenshot',
                    'input' => 'switch',
                ],
            ],
            [
                'key' => 'payment_bank_transfer_instructions',
                'value' => 'পছন্দের ব্যাংক অ্যাকাউন্টে ফান্ড ট্রান্সফার বা ডিপোজিট করে Transaction Reference অথবা পেমেন্ট রসিদ/স্ক্রিনশট আপলোড করুন।',
                'type' => 'string',
                'properties' => [
                    'label' => 'Bank Transfer Instructions',
                    'input' => 'textarea',
                ],
            ],
            [
                'key' => 'payment_pre_order_allow_advance_online',
                'value' => '1',
                'type' => 'boolean',
                'properties' => [
                    'label' => 'Allow Pre-Order Partial Advance via Gateways',
                    'input' => 'switch',
                ],
            ],
        ];

        foreach ($settings as $setting) {
            $attributes = [
                'group' => 'payment_gateways',
                'key' => $setting['key'],
            ];

            $existing = DB::table('settings')->where($attributes)->first();

            if ($existing !== null) {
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
                'is_public' => false,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        Cache::forget('application_settings:v1');
        app(SettingService::class)->clearCache();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('settings')
            ->where('group', 'payment_gateways')
            ->delete();

        Cache::forget('application_settings:v1');
        app(SettingService::class)->clearCache();
    }
};

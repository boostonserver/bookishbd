<?php

declare(strict_types=1);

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
        $settings = [
            [
                'key' => 'pre_order_notice_title',
                'value' => 'প্রি-অর্ডার সংক্রান্ত তথ্য',
                'type' => 'string',
                'group' => 'pre_order',
                'properties' => [
                    'label' => 'Pre-Order Box Title (প্রি-অর্ডার বক্সের শিরোনাম)',
                    'input' => 'text',
                    'description' => 'প্রি-অর্ডার বইয়ের নোটিশ বক্সের উপরের শিরোনাম (ডিফল্ট: প্রি-অর্ডার সংক্রান্ত তথ্য)।',
                ],
                'is_public' => true,
            ],
            [
                'key' => 'pre_order_default_message',
                'value' => 'এই বইটি বর্তমানে প্রি-অর্ডারে রয়েছে। কোন অগ্রিম পেমেন্ট ছাড়াই সরাসরি বুকিং করতে পারবেন। বাকি টাকা বই হাতে পাওয়ার পর ক্যাশ অন ডেলিভারিতে পরিশোধযোগ্য।',
                'type' => 'text',
                'group' => 'pre_order',
                'properties' => [
                    'label' => 'Pre-Order Default Notice (প্রি-অর্ডারের কেন্দ্রীয় সাধারণ বার্তা)',
                    'input' => 'textarea',
                    'description' => 'এডমিন এখানে যা লিখে দেবেন, ওয়েবসাইটের সকল প্রি-অর্ডার বইয়ের নোটিশ বক্সে স্বয়ংক্রিয়ভাবে এই বার্তাটি প্রদর্শিত হবে (যদি না কোনো বইতে আলাদা কাস্টম বার্তা দেওয়া থাকে)।',
                ],
                'is_public' => true,
            ],
        ];

        foreach ($settings as $setting) {
            $existing = DB::table('settings')->where('key', $setting['key'])->first();

            if (! $existing) {
                DB::table('settings')->insert([
                    'key' => $setting['key'],
                    'value' => $setting['value'],
                    'type' => $setting['type'],
                    'group' => $setting['group'],
                    'properties' => json_encode($setting['properties'], JSON_UNESCAPED_UNICODE),
                    'is_public' => $setting['is_public'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        Cache::forget('application_settings:v1');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $keys = [
            'pre_order_notice_title',
            'pre_order_default_message',
        ];

        DB::table('settings')->whereIn('key', $keys)->delete();
        Cache::forget('application_settings:v1');
    }
};

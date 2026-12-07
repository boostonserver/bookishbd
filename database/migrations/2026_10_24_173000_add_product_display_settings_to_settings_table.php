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
                'key' => 'homepage_newly_released_limit',
                'value' => '12',
                'type' => 'integer',
                'group' => 'general',
                'properties' => [
                    'label' => 'Homepage Newly Published Books Count',
                    'input' => 'select',
                    'options' => [
                        '6' => '৬ টি বই (১ লাইন)',
                        '12' => '১২ টি বই (২ লাইন - প্রস্তাবিত)',
                        '18' => '১৮ টি বই (৩ লাইন)',
                        '24' => '২৪ টি বই (৪ লাইন)',
                    ],
                    'description' => 'হোমপেজে নতুন প্রকাশিত বই সেকশনে মোট কয়টি বই প্রদর্শিত হবে। ডেস্কটপে প্রতি লাইনে ৬টি বই থাকায় এটি সর্বদা ৬ এর গুণিতকে সাজানো থাকে।',
                ],
                'is_public' => true,
            ],
            [
                'key' => 'catalog_products_per_page',
                'value' => '24',
                'type' => 'integer',
                'group' => 'general',
                'properties' => [
                    'label' => 'Catalog & Archive Pages Per Page',
                    'input' => 'select',
                    'options' => [
                        '12' => '১২ টি বই',
                        '18' => '১৮ টি বই',
                        '24' => '২৪ টি বই (প্রস্তাবিত)',
                        '30' => '৩০ টি বই',
                        '36' => '৩৬ টি বই',
                        '48' => '৪৮ টি বই',
                    ],
                    'description' => 'ক্যাটাগরি, লেখক, অনুবাদক, প্রকাশনী ও সার্চ পেজে প্রতি পৃষ্ঠায় কয়টি করে বই প্রদর্শিত হবে।',
                ],
                'is_public' => true,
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
                DB::table('settings')->where($attributes)->update([
                    'deleted_at' => null,
                    'type' => $setting['type'],
                    'properties' => json_encode(
                        $setting['properties'],
                        JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE
                    ),
                    'is_public' => $setting['is_public'],
                    'updated_at' => $now,
                ]);
            } else {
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
        DB::table('settings')
            ->whereIn('key', ['homepage_newly_released_limit', 'catalog_products_per_page'])
            ->delete();

        Cache::forget('application_settings:v1');
    }
};

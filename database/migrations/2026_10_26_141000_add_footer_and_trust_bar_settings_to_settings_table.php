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
            // 1. Trust Bar
            [
                'key' => 'footer_trust_bar_enabled',
                'value' => '1',
                'type' => 'boolean',
                'group' => 'footer',
                'properties' => [
                    'label' => 'Enable Top Trust Bar',
                    'input' => 'switch',
                ],
                'is_public' => true,
            ],
            [
                'key' => 'footer_trust_1_title',
                'value' => 'দ্রুত ডেলিভারি',
                'type' => 'string',
                'group' => 'footer',
                'properties' => [
                    'label' => 'Trust Feature 1 Title',
                    'input' => 'text',
                ],
                'is_public' => true,
            ],
            [
                'key' => 'footer_trust_1_subtitle',
                'value' => 'সারা দেশে দ্রুততম সময়ে পৌঁছে দেওয়া হয়',
                'type' => 'string',
                'group' => 'footer',
                'properties' => [
                    'label' => 'Trust Feature 1 Subtitle',
                    'input' => 'text',
                ],
                'is_public' => true,
            ],
            [
                'key' => 'footer_trust_2_title',
                'value' => '১০০% আসল বই',
                'type' => 'string',
                'group' => 'footer',
                'properties' => [
                    'label' => 'Trust Feature 2 Title',
                    'input' => 'text',
                ],
                'is_public' => true,
            ],
            [
                'key' => 'footer_trust_2_subtitle',
                'value' => 'সরাসরি প্রকাশনী থেকে সংগৃহীত খাঁটি বই',
                'type' => 'string',
                'group' => 'footer',
                'properties' => [
                    'label' => 'Trust Feature 2 Subtitle',
                    'input' => 'text',
                ],
                'is_public' => true,
            ],
            [
                'key' => 'footer_trust_3_title',
                'value' => 'নিরাপদ পেমেন্ট',
                'type' => 'string',
                'group' => 'footer',
                'properties' => [
                    'label' => 'Trust Feature 3 Title',
                    'input' => 'text',
                ],
                'is_public' => true,
            ],
            [
                'key' => 'footer_trust_3_subtitle',
                'value' => 'বিকাশ, নগদ ও কার্ডে ১০০% সিকিউর পে',
                'type' => 'string',
                'group' => 'footer',
                'properties' => [
                    'label' => 'Trust Feature 3 Subtitle',
                    'input' => 'text',
                ],
                'is_public' => true,
            ],
            [
                'key' => 'footer_trust_4_title',
                'value' => 'সহজ রিটার্ন',
                'type' => 'string',
                'group' => 'footer',
                'properties' => [
                    'label' => 'Trust Feature 4 Title',
                    'input' => 'text',
                ],
                'is_public' => true,
            ],
            [
                'key' => 'footer_trust_4_subtitle',
                'value' => 'কোনো ত্রুটি পেলে দ্রুত পরিবর্তনের সুযোগ',
                'type' => 'string',
                'group' => 'footer',
                'properties' => [
                    'label' => 'Trust Feature 4 Subtitle',
                    'input' => 'text',
                ],
                'is_public' => true,
            ],

            // 2. Brand & Social
            [
                'key' => 'footer_about_text',
                'value' => 'বাংলাদেশের সেরা ও খাঁটি বইয়ের বিশ্বস্ত ই-কমার্স প্ল্যাটফর্ম। বিশুদ্ধ জ্ঞান ও আত্মশুদ্ধির পথচলায় গ্রন্থবাজার সবসময় আপনার পাশে।',
                'type' => 'text',
                'group' => 'footer',
                'properties' => [
                    'label' => 'Footer About Text',
                    'input' => 'textarea',
                ],
                'is_public' => true,
            ],
            [
                'key' => 'social_facebook_url',
                'value' => 'https://facebook.com',
                'type' => 'string',
                'group' => 'footer',
                'properties' => [
                    'label' => 'Facebook URL',
                    'input' => 'url',
                ],
                'is_public' => true,
            ],
            [
                'key' => 'social_youtube_url',
                'value' => 'https://youtube.com',
                'type' => 'string',
                'group' => 'footer',
                'properties' => [
                    'label' => 'YouTube Channel URL',
                    'input' => 'url',
                ],
                'is_public' => true,
            ],
            [
                'key' => 'social_whatsapp_url',
                'value' => 'https://wa.me/8801338710422',
                'type' => 'string',
                'group' => 'footer',
                'properties' => [
                    'label' => 'WhatsApp Number or Link',
                    'input' => 'text',
                ],
                'is_public' => true,
            ],
            [
                'key' => 'social_instagram_url',
                'value' => '',
                'type' => 'string',
                'group' => 'footer',
                'properties' => [
                    'label' => 'Instagram URL',
                    'input' => 'url',
                ],
                'is_public' => true,
            ],
            [
                'key' => 'social_twitter_url',
                'value' => '',
                'type' => 'string',
                'group' => 'footer',
                'properties' => [
                    'label' => 'Twitter/X URL',
                    'input' => 'url',
                ],
                'is_public' => true,
            ],

            // 3. Columns 2 & 3
            [
                'key' => 'footer_col2_title',
                'value' => 'দ্রুত লিঙ্কসমূহ',
                'type' => 'string',
                'group' => 'footer',
                'properties' => [
                    'label' => 'Footer Column 2 Title',
                    'input' => 'text',
                ],
                'is_public' => true,
            ],
            [
                'key' => 'footer_col3_title',
                'value' => 'গ্রাহক সেবা ও সহায়তা',
                'type' => 'string',
                'group' => 'footer',
                'properties' => [
                    'label' => 'Footer Column 3 Title',
                    'input' => 'text',
                ],
                'is_public' => true,
            ],
            [
                'key' => 'footer_support_phone',
                'value' => '০১৩৩৮-৭১০৪২২',
                'type' => 'string',
                'group' => 'footer',
                'properties' => [
                    'label' => 'Footer Support Phone',
                    'input' => 'text',
                ],
                'is_public' => true,
            ],
            [
                'key' => 'footer_support_email',
                'value' => 'support@granthobazar.com',
                'type' => 'string',
                'group' => 'footer',
                'properties' => [
                    'label' => 'Footer Support Email',
                    'input' => 'email',
                ],
                'is_public' => true,
            ],

            // 4. Column 4 (Payment Partners)
            [
                'key' => 'footer_payment_title',
                'value' => 'পেমেন্ট ও ডেলিভারি পার্টনার',
                'type' => 'string',
                'group' => 'footer',
                'properties' => [
                    'label' => 'Footer Payment Title',
                    'input' => 'text',
                ],
                'is_public' => true,
            ],
            [
                'key' => 'footer_payment_text',
                'value' => 'বিকাশ, নগদ, রকেট, ডেবিট/ক্রেডিট কার্ড এবং ক্যাশ অন ডেলিভারির মাধ্যমে সারাদেশে নিরাপদ হোম ডেলিভারি।',
                'type' => 'text',
                'group' => 'footer',
                'properties' => [
                    'label' => 'Footer Payment Description Text',
                    'input' => 'textarea',
                ],
                'is_public' => true,
            ],

            // 5. Bottom Copyright & Policy Links
            [
                'key' => 'footer_copyright_text',
                'value' => '© {year} Granthobazar. সর্বস্বত্ব সংরক্ষিত।',
                'type' => 'string',
                'group' => 'footer',
                'properties' => [
                    'label' => 'Footer Copyright Text',
                    'input' => 'text',
                ],
                'is_public' => true,
            ],
            [
                'key' => 'footer_policy_links_enabled',
                'value' => '1',
                'type' => 'boolean',
                'group' => 'footer',
                'properties' => [
                    'label' => 'Enable Policy Links',
                    'input' => 'switch',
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

        Cache::forget('settings');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $keys = [
            'footer_trust_bar_enabled',
            'footer_trust_1_title',
            'footer_trust_1_subtitle',
            'footer_trust_2_title',
            'footer_trust_2_subtitle',
            'footer_trust_3_title',
            'footer_trust_3_subtitle',
            'footer_trust_4_title',
            'footer_trust_4_subtitle',
            'footer_about_text',
            'social_facebook_url',
            'social_youtube_url',
            'social_whatsapp_url',
            'social_instagram_url',
            'social_twitter_url',
            'footer_col2_title',
            'footer_col3_title',
            'footer_support_phone',
            'footer_support_email',
            'footer_payment_title',
            'footer_payment_text',
            'footer_copyright_text',
            'footer_policy_links_enabled',
        ];

        DB::table('settings')->whereIn('key', $keys)->delete();
        Cache::forget('settings');
    }
};

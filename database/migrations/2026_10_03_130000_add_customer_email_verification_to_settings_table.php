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
        $setting = [
            'key' => 'customer_email_verification',
            'value' => 'optional',
            'type' => 'string',
            'group' => 'mail',
            'properties' => [
                'label' => 'Customer Email Verification',
                'input' => 'select',
                'options' => [
                    'optional' => 'Optional / Direct Active (No Verification Required)',
                    'mandatory' => 'Mandatory (Must Verify Email via SMTP)',
                ],
                'description' => 'If mandatory is selected, a valid SMTP configuration is required below. When optional, accounts become active immediately upon registration without email verification.',
            ],
            'is_public' => false,
        ];

        $attributes = [
            'group' => $setting['group'],
            'key' => $setting['key'],
        ];

        $existing = DB::table('settings')->where($attributes)->first();
        $now = now();

        if ($existing !== null) {
            if ($existing->deleted_at !== null) {
                DB::table('settings')->where($attributes)->update([
                    'deleted_at' => null,
                    'updated_at' => $now,
                ]);
            }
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
                'deleted_at' => null,
            ]);
        }

        Cache::forget('application_settings:v1');
        if (app()->bound(SettingService::class)) {
            app(SettingService::class)->clearCache();
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('settings')->where('key', 'customer_email_verification')->delete();
        Cache::forget('application_settings:v1');
        if (app()->bound(SettingService::class)) {
            app(SettingService::class)->clearCache();
        }
    }
};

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
        $mailSettings = [
            [
                'key' => 'mail_mailer',
                'value' => 'smtp',
                'type' => 'string',
                'group' => 'mail',
                'properties' => [
                    'label' => 'Mail Driver',
                    'input' => 'select',
                    'options' => [
                        'smtp' => 'SMTP (Gmail / Webmail / Brevo / Sendgrid)',
                        'log' => 'Log (Local debugging file)',
                        'sendmail' => 'Sendmail (Server default)',
                    ],
                    'description' => 'Select SMTP to deliver real emails to customer inboxes.',
                ],
                'is_public' => false,
            ],
            [
                'key' => 'mail_host',
                'value' => 'smtp.gmail.com',
                'type' => 'string',
                'group' => 'mail',
                'properties' => [
                    'label' => 'SMTP Host',
                    'input' => 'text',
                    'placeholder' => 'e.g. smtp.gmail.com or mail.granthobazar.com',
                    'description' => 'For Gmail use smtp.gmail.com. For cPanel Webmail use your server hostname.',
                ],
                'is_public' => false,
            ],
            [
                'key' => 'mail_port',
                'value' => '587',
                'type' => 'string',
                'group' => 'mail',
                'properties' => [
                    'label' => 'SMTP Port',
                    'input' => 'text',
                    'placeholder' => '587 or 465',
                    'description' => 'Typically 587 (for TLS) or 465 (for SSL).',
                ],
                'is_public' => false,
            ],
            [
                'key' => 'mail_username',
                'value' => '',
                'type' => 'string',
                'group' => 'mail',
                'properties' => [
                    'label' => 'SMTP Username / Email',
                    'input' => 'text',
                    'placeholder' => 'your-email@gmail.com',
                    'description' => 'Your full Gmail address or domain email account.',
                ],
                'is_public' => false,
            ],
            [
                'key' => 'mail_password',
                'value' => '',
                'type' => 'string',
                'group' => 'mail',
                'properties' => [
                    'label' => 'SMTP Password / App Password',
                    'input' => 'password',
                    'placeholder' => 'Enter SMTP or Google App Password',
                    'description' => 'For Gmail, use a 16-character Google App Password (not your normal password).',
                ],
                'is_public' => false,
            ],
            [
                'key' => 'mail_encryption',
                'value' => 'tls',
                'type' => 'string',
                'group' => 'mail',
                'properties' => [
                    'label' => 'Encryption Type',
                    'input' => 'select',
                    'options' => [
                        'tls' => 'TLS (Recommended for Port 587)',
                        'ssl' => 'SSL (Port 465)',
                        'null' => 'None (Insecure)',
                    ],
                ],
                'is_public' => false,
            ],
            [
                'key' => 'mail_from_address',
                'value' => 'support@granthobazar.com',
                'type' => 'string',
                'group' => 'mail',
                'properties' => [
                    'label' => 'Sender Email Address (From)',
                    'input' => 'email',
                    'placeholder' => 'support@granthobazar.com',
                    'description' => 'The sender address that recipients see in their inbox.',
                ],
                'is_public' => false,
            ],
            [
                'key' => 'mail_from_name',
                'value' => 'Granthobazar',
                'type' => 'string',
                'group' => 'mail',
                'properties' => [
                    'label' => 'Sender Name (From Name)',
                    'input' => 'text',
                    'placeholder' => 'Granthobazar',
                    'description' => 'The friendly name that appears on outgoing emails.',
                ],
                'is_public' => false,
            ],
        ];

        $now = now();

        foreach ($mailSettings as $setting) {
            $attributes = [
                'group' => $setting['group'],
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
                'is_public' => $setting['is_public'],
                'created_at' => $now,
                'updated_at' => $now,
                'deleted_at' => null,
            ]);
        }

        // Cache clear korchi jate admin panel e sathe sathe reflect kore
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
        DB::table('settings')->where('group', 'mail')->delete();
        Cache::forget('application_settings:v1');
        if (app()->bound(SettingService::class)) {
            app(SettingService::class)->clearCache();
        }
    }
};

<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Setting;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PopupService
{
    private const CACHE_KEY = 'granthobazar_popup_settings:v1';

    /**
     * Default fallback configuration values.
     */
    private const DEFAULTS = [
        'popup_enabled' => '0',
        'popup_title' => 'বিশেষ অফারে বই কিনুন!',
        'popup_description' => 'গ্রন্থবাজার থেকে আকর্ষণীয় ছাড়ে পছন্দের বই অর্ডার করুন।',
        'popup_image' => '',
        'popup_link' => '/offers',
        'popup_open_new_tab' => '0',
        'popup_delay_seconds' => '2',
        'popup_frequency' => 'session', // always, session, once_daily, once_weekly
        'popup_target_page' => 'homepage', // homepage, all
    ];

    /**
     * Retrieve all popup settings with cache.
     *
     * @return array<string, string|null>
     */
    public function all(): array
    {
        return Cache::remember(self::CACHE_KEY, now()->addDays(7), function (): array {
            $keys = array_keys(self::DEFAULTS);
            $dbSettings = Setting::query()->whereIn('key', $keys)->pluck('value', 'key')->toArray();

            return array_merge(self::DEFAULTS, $dbSettings);
        });
    }

    /**
     * Retrieve a specific popup setting with fallback.
     */
    public function get(string $key, ?string $default = null): ?string
    {
        $all = $this->all();

        return $all[$key] ?? $default ?? self::DEFAULTS[$key] ?? null;
    }

    /**
     * Check if the popup is enabled.
     */
    public function isEnabled(): bool
    {
        return $this->get('popup_enabled', '0') === '1';
    }

    /**
     * Get the full URL of the popup banner image.
     */
    public function getImageUrl(): ?string
    {
        $path = $this->get('popup_image');
        if (empty($path)) {
            return null;
        }

        if (Str::startsWith($path, ['http://', 'https://', '/'])) {
            return $path;
        }

        if (Storage::disk('public')->exists($path)) {
            return asset('storage/' . $path);
        }

        return asset($path);
    }

    /**
     * Update all popup settings in database and refresh cache.
     *
     * @param array<string, mixed> $data
     * @param UploadedFile|null $imageFile
     */
    public function updateAll(array $data, ?UploadedFile $imageFile = null): void
    {
        // Handle image upload from computer or media selection
        if ($imageFile instanceof UploadedFile) {
            $oldImage = $this->get('popup_image');
            if ($oldImage && !Str::startsWith($oldImage, ['http', '/media']) && Storage::disk('public')->exists($oldImage)) {
                Storage::disk('public')->delete($oldImage);
            }

            $path = app(\App\Services\Image\ImageOptimizationService::class)->storeOptimized(
                $imageFile,
                'popups',
                'public',
                1200,
                1200,
                85,
                'webp'
            );
            $data['popup_image'] = $path;
        } elseif (!empty($data['popup_image_path'])) {
            $data['popup_image'] = $data['popup_image_path'];
        }

        foreach ($data as $key => $value) {
            if (!array_key_exists($key, self::DEFAULTS)) {
                continue;
            }

            Setting::query()->updateOrCreate(
                ['key' => $key],
                [
                    'group' => 'popup',
                    'value' => (string) ($value ?? ''),
                    'type' => $key === 'popup_image' ? 'image' : ($key === 'popup_enabled' ? 'boolean' : 'string'),
                    'is_public' => true,
                    'properties' => [
                        'label' => ucwords(str_replace('_', ' ', $key)),
                        'input' => $key === 'popup_image' ? 'file' : ($key === 'popup_enabled' ? 'checkbox' : 'text'),
                    ],
                ]
            );
        }

        Cache::forget(self::CACHE_KEY);
    }
}

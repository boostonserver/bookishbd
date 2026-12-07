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
        'popup_logged_in_image' => '',
        'popup_logged_in_link' => '',
        'popup_logged_in_title' => '',
        'popup_logged_in_fallback' => 'fallback_guest', // fallback_guest, hide_when_empty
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
     * Get the full URL of the guest/default popup banner image.
     */
    public function getImageUrl(): ?string
    {
        return $this->resolveImageUrl($this->get('popup_image'));
    }

    /**
     * Get the full URL of the logged-in customer popup banner image.
     */
    public function getLoggedInImageUrl(): ?string
    {
        return $this->resolveImageUrl($this->get('popup_logged_in_image'));
    }

    /**
     * Resolve popup image, link, and title for the current storefront audience.
     *
     * @return array{image_url: string, link: string, title: string, audience: string}|null
     */
    public function resolveForCustomer(bool $isLoggedIn): ?array
    {
        $guestImageUrl = $this->getImageUrl();
        $guestLink = trim((string) $this->get('popup_link', '/offers')) ?: '/offers';
        $guestTitle = trim((string) $this->get('popup_title', 'Promotional Offer')) ?: 'Promotional Offer';

        if (!$isLoggedIn) {
            if (empty($guestImageUrl)) {
                return null;
            }

            return [
                'image_url' => $guestImageUrl,
                'link' => $guestLink,
                'title' => $guestTitle,
                'audience' => 'guest',
            ];
        }

        $loggedInImageUrl = $this->getLoggedInImageUrl();
        if (!empty($loggedInImageUrl)) {
            $loggedInLink = trim((string) $this->get('popup_logged_in_link', '')) ?: $guestLink;
            $loggedInTitle = trim((string) $this->get('popup_logged_in_title', '')) ?: $guestTitle;

            return [
                'image_url' => $loggedInImageUrl,
                'link' => $loggedInLink,
                'title' => $loggedInTitle,
                'audience' => 'customer',
            ];
        }

        if ($this->get('popup_logged_in_fallback', 'fallback_guest') === 'hide_when_empty' || empty($guestImageUrl)) {
            return null;
        }

        return [
            'image_url' => $guestImageUrl,
            'link' => $guestLink,
            'title' => $guestTitle,
            'audience' => 'guest',
        ];
    }

    /**
     * Resolve a stored relative path or URL into a full public URL.
     */
    private function resolveImageUrl(?string $path): ?string
    {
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
     * @param UploadedFile|null $loggedInImageFile
     */
    public function updateAll(array $data, ?UploadedFile $imageFile = null, ?UploadedFile $loggedInImageFile = null): void
    {
        $imageInputs = [
            ['key' => 'popup_image', 'path_key' => 'popup_image_path', 'file' => $imageFile, 'clear_on_empty' => false],
            ['key' => 'popup_logged_in_image', 'path_key' => 'popup_logged_in_image_path', 'file' => $loggedInImageFile, 'clear_on_empty' => true],
        ];

        foreach ($imageInputs as $input) {
            $settingKey = $input['key'];
            $pathKey = $input['path_key'];
            $file = $input['file'];

            if ($file instanceof UploadedFile) {
                $oldImage = $this->get($settingKey);
                if ($oldImage && !Str::startsWith($oldImage, ['http', '/media']) && Storage::disk('public')->exists($oldImage)) {
                    Storage::disk('public')->delete($oldImage);
                }

                $data[$settingKey] = app(\App\Services\Image\ImageOptimizationService::class)->storeOptimized(
                    $file,
                    'popups',
                    'public',
                    1200,
                    1200,
                    85,
                    'webp'
                );
            } elseif (array_key_exists($pathKey, $data)) {
                $newPath = trim((string) ($data[$pathKey] ?? ''));
                if ($newPath !== '' || $input['clear_on_empty']) {
                    $data[$settingKey] = $newPath;
                }
            }
        }

        foreach ($data as $key => $value) {
            if (!array_key_exists($key, self::DEFAULTS)) {
                continue;
            }

            $isImage = in_array($key, ['popup_image', 'popup_logged_in_image'], true);

            Setting::query()->updateOrCreate(
                ['key' => $key],
                [
                    'group' => 'popup',
                    'value' => (string) ($value ?? ''),
                    'type' => $isImage ? 'image' : ($key === 'popup_enabled' ? 'boolean' : 'string'),
                    'is_public' => true,
                    'properties' => [
                        'label' => ucwords(str_replace('_', ' ', $key)),
                        'input' => $isImage ? 'file' : ($key === 'popup_enabled' ? 'checkbox' : 'text'),
                    ],
                ]
            );
        }

        Cache::forget(self::CACHE_KEY);
    }
}

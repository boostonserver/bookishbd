<?php

use App\Services\SettingService;
use App\Services\ThemeService;

if (! function_exists('theme_asset')) {
    function theme_asset(string $path): string
    {
        $theme = app(ThemeService::class)->current();
        $relativePath = 'themes/'.$theme->layout.'/assets/'.ltrim($path, '/');
        $fullPath = public_path($relativePath);
        $version = file_exists($fullPath) ? (string) filemtime($fullPath) : '1';

        return asset($relativePath) . '?v=' . $version;
    }
}

if (! function_exists('setting')) {
    function setting(string $key, mixed $default = null): mixed
    {
        return app(SettingService::class)->get($key, $default);
    }
}

if (! function_exists('setting_group_icon')) {
    function setting_group_icon(string $group): string
    {
        return match ($group) {
            'general' => 'fas fa-cog',
            'ecommerce' => 'fas fa-shopping-cart',
            'checkout' => 'fas fa-credit-card',
            'payment_gateways' => 'fas fa-money-check-alt',
            'pre_order' => 'fas fa-calendar-check',
            'inventory' => 'fas fa-boxes',
            'shipping' => 'fas fa-truck',
            'tax' => 'fas fa-percent',
            'contact' => 'fas fa-address-book',
            'notification' => 'fas fa-bell',
            'mail' => 'fas fa-envelope-open-text',
            'wallet' => 'fas fa-wallet',
            'customer' => 'fas fa-user-check',
            'announcement' => 'fas fa-bullhorn',
            'seo' => 'fas fa-search',
            'system' => 'fas fa-server',
            default => 'fas fa-sliders-h',
        };
    }
}

if (! function_exists('setting_input_type')) {
    function setting_input_type(
        string $input,
        string $type
    ): string {
        if (in_array($input, [
            'text',
            'email',
            'tel',
            'url',
            'number',
            'password',
        ], true)) {
            return $input;
        }

        return match ($type) {
            'integer', 'float', 'decimal' => 'number',
            default => 'text',
        };
    }
}

if (! function_exists('image_thumb')) {
    function image_thumb(
        ?string $pathOrUrl,
        ?int $width = null,
        ?int $height = null,
        int $quality = 82,
        string $format = 'webp'
    ): string {
        return app(\App\Services\Image\ImageOptimizationService::class)->thumb(
            $pathOrUrl,
            $width,
            $height,
            $quality,
            $format
        );
    }
}

if (! function_exists('image_optimize_and_store')) {
    function image_optimize_and_store(
        \Illuminate\Http\UploadedFile $file,
        string $folder,
        string $disk = 'public',
        ?int $maxWidth = 1600,
        ?int $maxHeight = 1600,
        int $quality = 85,
        string $format = 'webp'
    ): string {
        return app(\App\Services\Image\ImageOptimizationService::class)->storeOptimized(
            $file,
            $folder,
            $disk,
            $maxWidth,
            $maxHeight,
            $quality,
            $format
        );
    }
}

if (! function_exists('to_bn_number')) {
    function to_bn_number(mixed $number): string
    {
        if ($number === null || $number === '') {
            return '';
        }

        $bn = ['০', '১', '২', '৩', '৪', '৫', '৬', '৭', '৮', '৯'];

        return str_replace(range(0, 9), $bn, (string) $number);
    }
}



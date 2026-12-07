<?php

namespace App\Providers;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

class ViewServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        $defaultThemePath = base_path('themes/default');
        if (is_dir($defaultThemePath)) {
            View::addLocation($defaultThemePath);
            \Illuminate\Support\Facades\Blade::anonymousComponentPath($defaultThemePath);
        }

        View::composer('*', function ($view) {

            $siteName = setting('site_name', config('app.name'));
            $siteLogo = setting('site_logo');
            $supportPhone = setting('support_phone');

            $announcementEnabled = setting('announcement_bar_enabled', false);
            $announcementLeft = setting('announcement_left_text');
            $announcementCenter = setting('announcement_center_text');
            $announcementRight = setting('announcement_right_text') ?: ($supportPhone ? "হটলাইন: {$supportPhone}" : null);

            $logoUrl = null;

            if ($siteLogo) {
                if (Str::startsWith($siteLogo, ['http://', 'https://'])) {
                    $logoUrl = $siteLogo;
                } elseif (Storage::disk('public')->exists($siteLogo)) {
                    $logoUrl = asset('storage/' . ltrim($siteLogo, '/'));
                } elseif (file_exists(public_path(ltrim($siteLogo, '/')))) {
                    $logoUrl = asset(ltrim($siteLogo, '/'));
                }
            }

            if (! $logoUrl) {
                if (file_exists(public_path('images/logo.svg'))) {
                    $logoUrl = asset('images/logo.svg');
                } elseif (file_exists(public_path('themes/default/assets/images/logo.svg'))) {
                    $logoUrl = asset('themes/default/assets/images/logo.svg');
                }
            }

            $siteFavicon = setting('favicon');
            $faviconUrl = null;

            if ($siteFavicon) {
                if (Str::startsWith($siteFavicon, ['http://', 'https://'])) {
                    $faviconUrl = $siteFavicon;
                } elseif (Storage::disk('public')->exists($siteFavicon)) {
                    $faviconUrl = asset('storage/' . ltrim($siteFavicon, '/'));
                } elseif (file_exists(public_path(ltrim($siteFavicon, '/')))) {
                    $faviconUrl = asset(ltrim($siteFavicon, '/'));
                }
            }

            if (! $faviconUrl) {
                if (file_exists(public_path('favicon.ico'))) {
                    $faviconUrl = asset('favicon.ico');
                } elseif (file_exists(public_path('favicon.svg'))) {
                    $faviconUrl = asset('favicon.svg');
                } elseif (file_exists(public_path('images/favicon.ico'))) {
                    $faviconUrl = asset('images/favicon.ico');
                }
            }

            $view->with([
                'siteName' => $siteName,
                'logoUrl' => $logoUrl,
                'faviconUrl' => $faviconUrl,
                'supportPhone' => $supportPhone,
                'announcementEnabled' => $announcementEnabled,
                'announcementLeft' => $announcementLeft,
                'announcementCenter' => $announcementCenter,
                'announcementRight' => $announcementRight,
            ]);
        });
    }
}

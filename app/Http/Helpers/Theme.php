<?php

namespace App\Http\Helpers;

use App\DTO\ThemeData;
use App\Services\ThemeService;

final class Theme
{
    public static function current(): ThemeData
    {
        return app(ThemeService::class)->current();
    }

    public static function asset(string $path): string
    {
        return asset('themes/'.self::current()->layout.'/assets/'.ltrim($path, '/'));
    }

    public static function view(string $view): string
    {
        return "theme::{$view}";
    }
}

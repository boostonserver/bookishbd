<?php

namespace App\Http\Middleware;

use App\Services\ThemeService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\View;
use Illuminate\View\FileViewFinder;
use Symfony\Component\HttpFoundation\Response;

class LoadTheme
{
    public function __construct(private readonly ThemeService $themeService)
    {
        //
    }

    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $theme = $this->themeService->current();

        $themeName = trim((string) $theme->layout);

        abort_unless(
            preg_match('/\A[a-zA-Z0-9_-]+\z/', $themeName) === 1,
            500,
            'Invalid theme name.'
        );

        $themePath = base_path('themes/'.$themeName);

        abort_unless(
            is_dir($themePath),
            500,
            "Theme directory does not exist: {$themePath}"
        );

        View::share('theme', $theme);

        /** @var FileViewFinder $finder */
        $finder = View::getFinder();

        $originalPaths = $finder->getPaths();

        /*
         * Normal views:
         * view('index') => themes/default/index.blade.php
         */
        $finder->setPaths([$themePath]);
        $finder->flush();

        /*
         * Anonymous Blade components:
         * <x-layouts.app>
         * => themes/default/layouts/app.blade.php
         */
        Blade::anonymousComponentPath($themePath);

        try {
            return $next($request);
        } finally {
            $finder->setPaths($originalPaths);
            $finder->flush();
        }
    }
}

<?php

namespace App\Providers;

use Illuminate\Auth\Middleware\Authenticate;
use Illuminate\Auth\Middleware\RedirectIfAuthenticated;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\ServiceProvider;

class AuthServiceProvider extends ServiceProvider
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
        Authenticate::redirectUsing(
            function (Request $request): ?string {
                if ($request->expectsJson()) {
                    return null;
                }

                if ($request->is('admin') || $request->is('admin/*')) {
                    return route('admin.login');
                }

                if ($request->is('customer') || $request->is('customer/*')) {
                    return route('customer.login');
                }

                if ($request->is('publisher') || $request->is('publisher/*')) {
                    return route('publisher.login');
                }

                if ($request->is('author') || $request->is('author/*')) {
                    return route('author.login');
                }

                return route('customer.login');
            }
        );

        RedirectIfAuthenticated::redirectUsing(
            function (Request $request): ?string {
                if (
                    ($request->is('admin') || $request->is('admin/*'))
                    && Auth::guard('admin')->check()
                ) {
                    return route('admin.dashboard');
                }

                if (
                    ($request->is('customer') || $request->is('customer/*'))
                    && Auth::guard('customer')->check()
                ) {
                    return route('customer.dashboard');
                }

                if (
                    ($request->is('publisher') || $request->is('publisher/*'))
                    && Auth::guard('publisher')->check()
                ) {
                    return route('publisher.dashboard');
                }

                if (
                    ($request->is('author') || $request->is('author/*'))
                    && Auth::guard('author')->check()
                ) {
                    return route('author.dashboard');
                }

                return null;
            }
        );
    }
}

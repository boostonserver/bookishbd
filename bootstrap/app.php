<?php

use App\Http\Middleware\LoadTheme;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use RealRashid\SweetAlert\ToSweetAlert;


return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: function () {
          
            // Legacy web-user authentication routes include their own guest/auth middleware.
            // Do not wrap the whole file in auth or guest login/registration becomes unreachable.
            Route::middleware('web')
                ->group(base_path('routes/customer.php'));
        }
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'theme' => LoadTheme::class,
        ]);

        $middleware->validateCsrfTokens(except: [
            'checkout/quote',
        ]);

        $middleware->redirectGuestsTo(function (Request $request) {
            if ($request->is('admin') || $request->is('admin/*')) {
                return route('admin.login');
            }
            if ($request->is('author') || $request->is('author/*')) {
                return route('author.login');
            }
            if ($request->is('publisher') || $request->is('publisher/*')) {
                return route('publisher.login');
            }
            return route('customer.login');
        });

        $middleware->web(append: [
            ToSweetAlert::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->expectsJson() || $request->is('api/*') || $request->is('admin/media*')
        );
    })->create();

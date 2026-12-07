<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class SetAdminGuard
{
    /**
     * Handle an incoming request.
     *
     * Ensures all requests under the admin panel use the 'admin' auth guard exclusively,
     * preventing collision with customer/storefront auth sessions.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        Auth::shouldUse('admin');
        config(['auth.defaults.guard' => 'admin']);

        return $next($request);
    }
}

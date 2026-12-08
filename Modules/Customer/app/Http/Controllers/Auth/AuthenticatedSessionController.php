<?php

namespace Modules\Customer\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Customer\Auth\LoginRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('customer::auth.login');
    }

    /**
     * Handle an incoming authentication request.
     *
     * @param  LoginRequest  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(LoginRequest $request)
    {
        $request->authenticate();

        $request->session()->regenerate();

        $intendedPath = ltrim((string) parse_url((string) $request->session()->get('url.intended', ''), PHP_URL_PATH), '/');
        if ($intendedPath !== '' && (str_starts_with($intendedPath, 'admin') || str_starts_with($intendedPath, 'author') || str_starts_with($intendedPath, 'publisher'))) {
            $request->session()->forget('url.intended');
        }

        return redirect()->intended(route('customer.dashboard', absolute: false));
    }

    /**
     * Destroy an authenticated session.
     *
     * @param  Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Request $request)
    {
        Auth::guard('customer')->logout();

        if (Auth::guard('web')->check()) {
            Auth::guard('web')->logout();
        }

        // If an administrative or partner role is active, preserve their session
        if (Auth::guard('admin')->check() || Auth::guard('author')->check() || Auth::guard('publisher')->check()) {
            $request->session()->regenerate();
        } else {
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        return redirect('/');
    }
}

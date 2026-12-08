<?php

declare(strict_types=1);

namespace Modules\Publisher\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    public function create(): View
    {
        return view('publisher::auth.login');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge([
            'email' => mb_strtolower(trim((string) $request->input('email'))),
        ]);

        $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::guard('publisher')->attempt($request->only('email', 'password'), $request->boolean('remember'))) {
            throw ValidationException::withMessages([
                'email' => trans('auth.failed'),
            ]);
        }

        $publisher = Auth::guard('publisher')->user();
        if ($publisher !== null && ! $publisher->is_active) {
            Auth::guard('publisher')->logout();

            throw ValidationException::withMessages([
                'email' => 'আপনার প্রকাশক অ্যাকাউন্টটি বর্তমানে নিষ্ক্রিয় রয়েছে। অনুগ্রহ করে অ্যাডমিনের সাথে যোগাযোগ করুন।',
            ]);
        }

        $request->session()->regenerate();

        $intendedPath = (string) parse_url((string) $request->session()->get('url.intended', ''), PHP_URL_PATH);
        if ($intendedPath !== '' && ! str_starts_with(ltrim($intendedPath, '/'), 'publisher')) {
            $request->session()->forget('url.intended');
        }

        return redirect()->intended(route('publisher.dashboard'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('publisher')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}

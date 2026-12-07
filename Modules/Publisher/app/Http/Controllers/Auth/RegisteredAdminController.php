<?php

declare(strict_types=1);

namespace Modules\Publisher\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Publisher;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class RegisteredAdminController extends Controller
{
    public function create(): View
    {
        return view('publisher::auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:publishers,email'],
            'password' => ['required', 'string', 'confirmed', 'min:8'],
        ]);

        $publisher = Publisher::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'is_active' => true,
        ]);

        Auth::guard('publisher')->login($publisher);

        event(new Registered($publisher));

        return redirect()->route('publisher.dashboard');
    }
}

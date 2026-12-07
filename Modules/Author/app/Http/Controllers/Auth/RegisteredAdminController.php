<?php

declare(strict_types=1);

namespace Modules\Author\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Author;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class RegisteredAdminController extends Controller
{
    public function create(): View
    {
        return view('author::auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:authors,email'],
            'password' => ['required', 'string', 'confirmed', 'min:8'],
        ]);

        $author = Author::create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']) . '-' . strtolower(Str::random(4)),
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'is_active' => true,
        ]);

        Auth::guard('author')->login($author);

        event(new Registered($author));

        return redirect()->route('author.dashboard');
    }
}

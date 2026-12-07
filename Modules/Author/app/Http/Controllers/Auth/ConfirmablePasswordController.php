<?php

namespace Modules\Author\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class ConfirmablePasswordController extends Controller
{
    /**
     * Show the confirm password view.
     *
     * @param  Request  $request
     * @return \Illuminate\View\View
     */
    public function show(Request $request)
    {
        return view('author::auth.passwords.confirm');
    }

    /**
     * Confirm the user's password.
     *
     * @param  Request  $request
     * @return mixed
     */
    public function store(Request $request)
    {
        if (! Auth::guard('author')->validate([
            'email' => $request->user()->email,
            'password' => $request->password,
        ])) {
            throw ValidationException::withMessages([
                'password' => __('author.auth.password'),
            ]);
        }

        $request->session()->put('author.auth.password_confirmed_at', time());

        return redirect()->intended(route('customer.dashboard', absolute: false));
    }
}

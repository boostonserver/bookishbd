<?php

namespace Modules\Publisher\Http\Controllers\Auth;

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
        return view('publisher::auth.passwords.confirm');
    }

    /**
     * Confirm the user's password.
     *
     * @param  Request  $request
     * @return mixed
     */
    public function store(Request $request)
    {
        if (! Auth::guard('publisher')->validate([
            'email' => $request->user()->email,
            'password' => $request->password,
        ])) {
            throw ValidationException::withMessages([
                'password' => __('publisher.auth.password'),
            ]);
        }

        $request->session()->put('publisher.auth.password_confirmed_at', time());

        return redirect()->intended(route('publisher.dashboard', absolute: false));
    }
}

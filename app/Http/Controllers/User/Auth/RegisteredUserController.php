<?php

namespace App\Http\Controllers\User\Auth;;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('user.auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @param  Request  $request
     * @return \Illuminate\Http\RedirectResponse
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|confirmed|min:8',
        ]);

        Auth::guard()->login($customer = Customer::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]));

        try {
            app(\App\Services\Wallet\WalletService::class)->awardRegistrationBonus($customer);
        } catch (\Throwable $e) {
            // ignore
        }

        try {
            app(\App\Services\Points\PointService::class)->autoLinkGuestOrdersByPhone($customer);
        } catch (\Throwable $e) {
            // ignore
        }

        event(new Registered($customer));

        return redirect('dashboard');
    }
}

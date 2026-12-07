<?php

namespace Modules\Customer\Http\Controllers\Account;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Modules\Customer\Http\Requests\UpdatePasswordRequest;

final class PasswordController
{
    public function edit(): View
    {
        return view('customer::account.password.edit');
    }

    public function update(UpdatePasswordRequest $request): RedirectResponse
    {
        $customer = $request->user('customer');

        $customer->forceFill([
            'password' => Hash::make($request->validated('password')),
            'remember_token' => Str::random(60),
        ])->save();

        $request->session()->regenerate();
        $request->session()->put('auth.password_confirmed_at', time());

        return back()->with('status', 'Password changed successfully.');
    }
}

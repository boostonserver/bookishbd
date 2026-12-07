<?php

namespace Modules\Customer\Http\Controllers\Account;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Modules\Customer\Http\Requests\UpdateProfileRequest;

final class ProfileController
{
    public function edit(Request $request): View
    {
        return view('customer::account.profile.edit', [
            'customer' => $request->user('customer'),
        ]);
    }

    public function update(UpdateProfileRequest $request): RedirectResponse
    {
        $customer = $request->user('customer');
        $originalEmail = $customer->email;

        $customer->fill($request->validated());

        if ($customer->email !== $originalEmail) {
            $customer->email_verified_at = null;
        }

        $customer->save();

        try {
            app(\App\Services\Points\PointService::class)->autoLinkGuestOrdersByPhone($customer);
        } catch (\Throwable $e) {
            // ignore linking errors on profile update
        }

        return back()->with('status', 'Profile updated successfully.');
    }
}

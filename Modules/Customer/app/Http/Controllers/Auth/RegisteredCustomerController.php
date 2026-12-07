<?php

namespace Modules\Customer\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class RegisteredCustomerController extends Controller
{
    /**
     * Display the registration view.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('customer::auth.register');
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
        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|string|email|max:190|unique:customers,email',
            'phone' => 'nullable|string|max:20',
            'password' => 'required|string|confirmed|min:8',
        ]);

        $isVerificationMandatory = setting('customer_email_verification', 'optional') === 'mandatory';

        $customerData = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'password' => Hash::make($validated['password']),
        ];

        if (! $isVerificationMandatory) {
            $customerData['email_verified_at'] = now();
            $customerData['is_verified'] = true;
        }

        Auth::guard('customer')->login($customer = Customer::create($customerData));

        try {
            app(\App\Services\Wallet\WalletService::class)->awardRegistrationBonus($customer);
        } catch (\Throwable $e) {
            // ignore bonus errors on registration
        }

        try {
            app(\App\Services\Points\PointService::class)->autoLinkGuestOrdersByPhone($customer);
        } catch (\Throwable $e) {
            // ignore linking errors on registration
        }

        if ($isVerificationMandatory) {
            event(new Registered($customer));
        }

        return redirect()->route('customer.dashboard');
    }
}

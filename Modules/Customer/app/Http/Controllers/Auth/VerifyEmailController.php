<?php

namespace Modules\Customer\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Auth\Events\Verified;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class VerifyEmailController extends Controller
{
    /**
     * Mark the customer's email address as verified.
     */
    public function __invoke(Request $request, int|string $id, string $hash): RedirectResponse
    {
        $customer = Customer::findOrFail($id);

        if (! hash_equals((string) $hash, sha1($customer->getEmailForVerification()))) {
            abort(403, 'ভেরিফিকেশন লিংকটি সঠিক নয়।');
        }

        if (! $request->hasValidSignature()) {
            abort(403, 'ভেরিফিকেশন লিংকের মেয়াদ শেষ হয়ে গেছে।');
        }

        if (is_null($customer->email_verified_at)) {
            $customer->markEmailAsVerified();
            event(new Verified($customer));
        }

        // Auto login if not already logged in
        if (! auth('customer')->check()) {
            auth('customer')->login($customer);
        }

        return redirect()->route('customer.dashboard', ['verified' => 1]);
    }
}

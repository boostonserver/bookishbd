<?php

namespace Modules\Customer\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class EmailVerificationNotificationController extends Controller
{
    /**
     * Send a new email verification notification.
     *
     * @param  Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        if ($request->user('customer')->hasVerifiedEmail()) {
            return redirect()->intended(route('customer.dashboard', absolute: false));
        }

        try {
            $request->user('customer')->sendEmailVerificationNotification();
        } catch (\Throwable $e) {
            return back()->withErrors(['email' => 'Failed to send verification email. Please check SMTP configuration.']);
        }

        return back()->with('status', 'verification-link-sent');
    }
}

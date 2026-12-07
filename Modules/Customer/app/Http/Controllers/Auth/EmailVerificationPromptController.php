<?php

namespace Modules\Customer\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class EmailVerificationPromptController extends Controller
{
    /**
     * Display the email verification prompt.
     *
     * @param  Request  $request
     * @return mixed
     */
    public function __invoke(Request $request)
    {
        return $request->user('customer')->hasVerifiedEmail()
            ? redirect()->intended(route('customer.dashboard', absolute: false))
            : view('customer::auth.verify');
    }
}

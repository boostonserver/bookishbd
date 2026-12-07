@extends('admin::auth.layouts.green')

@php
    /*
    |--------------------------------------------------------------------------
    | Authentication URL resolver
    |--------------------------------------------------------------------------
    |
    | Prefer the explicit AdminLTE configuration, then an existing named
    | route, and finally a conventional URL path. This supports both Laravel UI and
    | newer authentication route names without hard-coding one installation.
    |
    */

    $resolveAuthUrl = static function (
        ?string $configuredValue,
        string|array|null $namedRoutes = null,
        ?string $fallbackPath = null,
        array $parameters = []
    ): ?string {
        if (filled($configuredValue)) {
            if (
                config('adminlte.use_route_url', false)
                && \Illuminate\Support\Facades\Route::has($configuredValue)
            ) {
                return route($configuredValue, $parameters);
            }

            return url($configuredValue);
        }

        foreach ((array) $namedRoutes as $namedRoute) {
            if (
                filled($namedRoute)
                && \Illuminate\Support\Facades\Route::has($namedRoute)
            ) {
                return route($namedRoute, $parameters);
            }
        }

        return filled($fallbackPath) ? url($fallbackPath) : null;
    };
@endphp

@php
    $verificationUrl = $resolveAuthUrl(
        null,
        ['verification.send', 'verification.resend'],
        'email/verification-notification'
    );

    $logoutUrl = $resolveAuthUrl(
        config('adminlte.logout_url', 'logout'),
        'logout',
        'logout'
    );
@endphp


@section('title', 'Verify Email Address')
@section('auth_heading_id', 'verify-heading')
@section('auth_badge_icon', 'fas fa-envelope-open-text')
@section('auth_badge', 'Email verification')
@section('auth_heading', 'Verify your email')
@section('auth_description', 'Confirm your email address before continuing to the administration portal.')

@section('auth_content')
    @if (session('resent') || session('status') === 'verification-link-sent')
        <div class="auth-alert auth-alert--success" role="status" aria-live="polite">
            <span class="auth-alert__icon" aria-hidden="true">
                <i class="fas fa-check-circle"></i>
            </span>

            <div>
                <strong>Verification link sent</strong>
                <p>A fresh verification link has been sent to your email address.</p>
            </div>
        </div>
    @endif

    <div class="auth-message-card">
        <span class="auth-message-card__icon" aria-hidden="true">
            <i class="fas fa-paper-plane"></i>
        </span>

        <div>
            <strong>Check your inbox</strong>

            <p>
                We sent a verification link to
                <span class="auth-message-card__emphasis">
                    {{ auth()->user()?->email ?? 'your registered email address' }}
                </span>.
                Open that message and select the verification link.
            </p>
        </div>
    </div>

    <form
        method="POST"
        action="{{ $verificationUrl }}"
        class="auth-form auth-form--compact"
        data-auth-form
    >
        @csrf

        <button
            type="submit"
            class="auth-submit"
            data-auth-submit
            data-loading-text="Sending link..."
        >
            <span class="auth-submit__label">Resend verification email</span>
            <i class="fas fa-redo-alt" aria-hidden="true"></i>
        </button>
    </form>

    @if ($logoutUrl)
        <form method="POST" action="{{ $logoutUrl }}" class="auth-inline-form">
            @csrf

            <button type="submit" class="auth-text-button">
                Sign out and use another account
            </button>
        </form>
    @endif
@endsection

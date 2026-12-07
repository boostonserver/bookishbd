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
        array $parameters = [],
    ): ?string {
        if (filled($configuredValue)) {
            if (config('adminlte.use_route_url', false) && \Illuminate\Support\Facades\Route::has($configuredValue)) {
                return route($configuredValue, $parameters);
            }

            return url($configuredValue);
        }

        foreach ((array) $namedRoutes as $namedRoute) {
            if (filled($namedRoute) && \Illuminate\Support\Facades\Route::has($namedRoute)) {
                return route($namedRoute, $parameters);
            }
        }

        return filled($fallbackPath) ? url($fallbackPath) : null;
    };
@endphp

@php
    $passwordEmailUrl = $resolveAuthUrl(
        config('adminlte.password_email_url', 'password/email'),
        'password.email',
        'password/email',
    );

    $loginUrl = $resolveAuthUrl(config('adminlte.login_url', 'login'), 'login', 'login');
@endphp


@section('title', 'Reset Password')
@section('auth_heading_id', 'forgot-password-heading')
@section('auth_badge_icon', 'fas fa-life-ring')
@section('auth_badge', 'Password recovery')
@section('auth_heading', 'Reset your password')
@section('auth_description', 'Enter your administrator email and we will send you a secure reset link.')

@section('auth_content')
    @if (session('status'))
        <div class="auth-alert auth-alert--success" role="status" aria-live="polite">
            <span class="auth-alert__icon" aria-hidden="true">
                <i class="fas fa-check-circle"></i>
            </span>

            <div>
                <strong>Email sent</strong>
                <p>{{ session('status') }}</p>
            </div>
        </div>
    @endif

    @if ($errors->any())
        <div class="auth-alert auth-alert--danger" role="alert" aria-live="polite">
            <span class="auth-alert__icon" aria-hidden="true">
                <i class="fas fa-exclamation-circle"></i>
            </span>

            <div>
                <strong>Reset link could not be sent</strong>
                <p>Please review your email address and try again.</p>
            </div>
        </div>
    @endif

    <form method="POST" action="{{ $passwordEmailUrl }}" class="auth-form" data-auth-form>
        @csrf

        <div class="auth-field">
            <label for="email">Email address</label>

            <div class="auth-input-group @error('email') auth-input-group--invalid @enderror">
                <span class="auth-input-group__icon" aria-hidden="true">
                    <i class="fas fa-envelope"></i>
                </span>

                <input id="email" type="email" name="email" value="{{ old('email') }}"
                    placeholder="admin@example.com" autocomplete="email" inputmode="email" required autofocus
                    @error('email')
                        aria-invalid="true"
                        aria-describedby="email-error"
                    @enderror>
            </div>

            @error('email')
                <span id="email-error" class="auth-field__error" role="alert">
                    {{ $message }}
                </span>
            @enderror
        </div>

        <button type="submit" class="auth-submit" data-auth-submit data-loading-text="Sending reset link...">
            <span class="auth-submit__label">Send password reset link</span>
            <i class="fas fa-paper-plane" aria-hidden="true"></i>
        </button>
    </form>

    @if ($loginUrl)
        <p class="auth-switch-link mt-4">
            Remembered your password?
            <a href="{{ $loginUrl }}">Return to sign in</a>
        </p>
    @endif
@endsection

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
    $passwordUpdateUrl = $resolveAuthUrl(
        null,
        'password.update',
        'password/reset'
    );

    $loginUrl = $resolveAuthUrl(
        config('adminlte.login_url', 'login'),
        'login',
        'login'
    );
@endphp


@section('title', 'Choose New Password')
@section('auth_heading_id', 'reset-password-heading')
@section('auth_badge_icon', 'fas fa-key')
@section('auth_badge', 'Password reset')
@section('auth_heading', 'Choose a new password')
@section('auth_description', 'Create a strong new password for your administrator account.')

@section('auth_content')
    @if ($errors->any())
        <div class="auth-alert auth-alert--danger" role="alert" aria-live="polite">
            <span class="auth-alert__icon" aria-hidden="true">
                <i class="fas fa-exclamation-circle"></i>
            </span>

            <div>
                <strong>Password could not be reset</strong>
                <p>Please review the highlighted fields and try again.</p>
            </div>
        </div>
    @endif

    <form
        method="POST"
        action="{{ $passwordUpdateUrl }}"
        class="auth-form"
        data-auth-form
    >
        @csrf

        <input type="hidden" name="token" value="{{ $token ?? request()->route('token') }}">

        <div class="auth-field">
            <label for="email">Email address</label>

            <div class="auth-input-group @error('email') auth-input-group--invalid @enderror">
                <span class="auth-input-group__icon" aria-hidden="true">
                    <i class="fas fa-envelope"></i>
                </span>

                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email', request('email')) }}"
                    placeholder="admin@example.com"
                    autocomplete="email"
                    inputmode="email"
                    required
                    autofocus
                    @error('email')
                        aria-invalid="true"
                        aria-describedby="email-error"
                    @enderror
                >
            </div>

            @error('email')
                <span id="email-error" class="auth-field__error" role="alert">
                    {{ $message }}
                </span>
            @enderror
        </div>

        <div class="auth-field">
            <label for="password">New password</label>

            <div class="auth-input-group @error('password') auth-input-group--invalid @enderror">
                <span class="auth-input-group__icon" aria-hidden="true">
                    <i class="fas fa-key"></i>
                </span>

                <input
                    id="password"
                    type="password"
                    name="password"
                    placeholder="Enter a strong new password"
                    autocomplete="new-password"
                    required
                    @error('password')
                        aria-invalid="true"
                        aria-describedby="password-error"
                    @enderror
                >

                <button
                    type="button"
                    class="auth-password-toggle"
                    data-password-toggle="password"
                    aria-label="Show password"
                    aria-controls="password"
                    aria-pressed="false"
                >
                    <i class="fas fa-eye" aria-hidden="true"></i>
                </button>
            </div>

            @error('password')
                <span id="password-error" class="auth-field__error" role="alert">
                    {{ $message }}
                </span>
            @enderror
        </div>

        <div class="auth-field">
            <label for="password_confirmation">Confirm new password</label>

            <div class="auth-input-group">
                <span class="auth-input-group__icon" aria-hidden="true">
                    <i class="fas fa-check-circle"></i>
                </span>

                <input
                    id="password_confirmation"
                    type="password"
                    name="password_confirmation"
                    placeholder="Repeat your new password"
                    autocomplete="new-password"
                    required
                >

                <button
                    type="button"
                    class="auth-password-toggle"
                    data-password-toggle="password_confirmation"
                    aria-label="Show password confirmation"
                    aria-controls="password_confirmation"
                    aria-pressed="false"
                >
                    <i class="fas fa-eye" aria-hidden="true"></i>
                </button>
            </div>
        </div>

        <button
            type="submit"
            class="auth-submit"
            data-auth-submit
            data-loading-text="Updating password..."
        >
            <span class="auth-submit__label">Update password securely</span>
            <i class="fas fa-arrow-right" aria-hidden="true"></i>
        </button>
    </form>

    @if ($loginUrl)
        <p class="auth-switch-link">
            Return to
            <a href="{{ $loginUrl }}">administrator sign in</a>
        </p>
    @endif
@endsection

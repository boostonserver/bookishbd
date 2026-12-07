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
    $registerUrl = $resolveAuthUrl(
        config('adminlte.register_url', 'register'),
        'register',
        'register'
    );

    $loginUrl = $resolveAuthUrl(
        config('adminlte.login_url', 'login'),
        'login',
        'login'
    );
@endphp


@section('title', 'Create Admin Account')
@section('auth_heading_id', 'register-heading')
@section('auth_badge_icon', 'fas fa-user-plus')
@section('auth_badge', 'Account registration')
@section('auth_heading', 'Create your account')
@section('auth_description', 'Register a secure administrator account to access the management portal.')

@section('auth_content')
    @if ($errors->any())
        <div class="auth-alert auth-alert--danger" role="alert" aria-live="polite">
            <span class="auth-alert__icon" aria-hidden="true">
                <i class="fas fa-exclamation-circle"></i>
            </span>

            <div>
                <strong>Registration could not be completed</strong>
                <p>Please review the highlighted fields and try again.</p>
            </div>
        </div>
    @endif

    <form
        method="POST"
        action="{{ $registerUrl }}"
        class="auth-form"
        data-auth-form
    >
        @csrf

        <div class="auth-field">
            <label for="name">Full name</label>

            <div class="auth-input-group @error('name') auth-input-group--invalid @enderror">
                <span class="auth-input-group__icon" aria-hidden="true">
                    <i class="fas fa-user"></i>
                </span>

                <input
                    id="name"
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Enter your full name"
                    autocomplete="name"
                    required
                    autofocus
                    @error('name')
                        aria-invalid="true"
                        aria-describedby="name-error"
                    @enderror
                >
            </div>

            @error('name')
                <span id="name-error" class="auth-field__error" role="alert">
                    {{ $message }}
                </span>
            @enderror
        </div>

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
                    value="{{ old('email') }}"
                    placeholder="admin@example.com"
                    autocomplete="email"
                    inputmode="email"
                    required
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
            <label for="password">Password</label>

            <div class="auth-input-group @error('password') auth-input-group--invalid @enderror">
                <span class="auth-input-group__icon" aria-hidden="true">
                    <i class="fas fa-key"></i>
                </span>

                <input
                    id="password"
                    type="password"
                    name="password"
                    placeholder="Create a strong password"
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
            <label for="password_confirmation">Confirm password</label>

            <div class="auth-input-group">
                <span class="auth-input-group__icon" aria-hidden="true">
                    <i class="fas fa-check-circle"></i>
                </span>

                <input
                    id="password_confirmation"
                    type="password"
                    name="password_confirmation"
                    placeholder="Repeat your password"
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
            data-loading-text="Creating account..."
        >
            <span class="auth-submit__label">Create administrator account</span>
            <i class="fas fa-arrow-right" aria-hidden="true"></i>
        </button>
    </form>

    @if ($loginUrl)
        <p class="auth-switch-link">
            Already have an account?
            <a href="{{ $loginUrl }}">Sign in</a>
        </p>
    @endif
@endsection

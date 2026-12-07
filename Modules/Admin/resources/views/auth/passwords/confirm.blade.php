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
    $confirmUrl = $resolveAuthUrl(
        null,
        ['password.confirm.store', 'password.confirm'],
        'password/confirm'
    );
@endphp


@section('title', 'Confirm Password')
@section('auth_heading_id', 'confirm-password-heading')
@section('auth_badge_icon', 'fas fa-user-shield')
@section('auth_badge', 'Security confirmation')
@section('auth_heading', 'Confirm your password')
@section('auth_description', 'This protected action requires your password before you can continue.')

@section('auth_content')
    @if ($errors->any())
        <div class="auth-alert auth-alert--danger" role="alert" aria-live="polite">
            <span class="auth-alert__icon" aria-hidden="true">
                <i class="fas fa-exclamation-circle"></i>
            </span>

            <div>
                <strong>Password confirmation failed</strong>
                <p>Please enter your current password and try again.</p>
            </div>
        </div>
    @endif

    <div class="auth-message-card auth-message-card--compact">
        <span class="auth-message-card__icon" aria-hidden="true">
            <i class="fas fa-shield-alt"></i>
        </span>

        <div>
            <strong>Protected administrative action</strong>
            <p>Your session is active, but this action requires fresh authentication.</p>
        </div>
    </div>

    <form
        method="POST"
        action="{{ $confirmUrl }}"
        class="auth-form"
        data-auth-form
    >
        @csrf

        <div class="auth-field">
            <label for="password">Current password</label>

            <div class="auth-input-group @error('password') auth-input-group--invalid @enderror">
                <span class="auth-input-group__icon" aria-hidden="true">
                    <i class="fas fa-key"></i>
                </span>

                <input
                    id="password"
                    type="password"
                    name="password"
                    placeholder="Enter your current password"
                    autocomplete="current-password"
                    required
                    autofocus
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

        <button
            type="submit"
            class="auth-submit"
            data-auth-submit
            data-loading-text="Confirming..."
        >
            <span class="auth-submit__label">Confirm and continue</span>
            <i class="fas fa-arrow-right" aria-hidden="true"></i>
        </button>
    </form>
@endsection

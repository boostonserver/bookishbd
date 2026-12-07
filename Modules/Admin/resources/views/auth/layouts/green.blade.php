@extends('adminlte::master')

@section('classes_body', 'hold-transition golden-auth-page')

@section('adminlte_css')
    @vite('Modules/Admin/resources/assets/css/auth-login.css')
    @stack('auth_css')
@stop

@section('body')
    <main class="auth-page">
        <div
            class="auth-background-decoration auth-background-decoration--one"
            aria-hidden="true"
        ></div>

        <div
            class="auth-background-decoration auth-background-decoration--two"
            aria-hidden="true"
        ></div>

        <section
            class="auth-container"
            aria-labelledby="@yield('auth_heading_id', 'auth-heading')"
        >
            <aside class="auth-showcase">
                <div class="auth-showcase__overlay" aria-hidden="true"></div>

                <div class="auth-showcase__content">
                    <a
                        href="{{ url('/') }}"
                        class="auth-brand"
                        aria-label="{{ config('app.name') }} home"
                    >
                        <span class="auth-brand__mark" aria-hidden="true">
                            <i class="fas fa-crown"></i>
                        </span>

                        <span class="auth-brand__name">
                            {{ config('app.name', 'Administration') }}
                        </span>
                    </a>

                    <div class="auth-showcase__message">
                        <span class="auth-eyebrow">Administration Portal</span>

                        <h1>
                            Powerful management.
                            <span>Beautifully simple.</span>
                        </h1>

                        <p>
                            Access your secure workspace to manage operations,
                            users, content and business performance.
                        </p>
                    </div>

                    <div class="auth-features">
                        <div class="auth-feature">
                            <span class="auth-feature__icon" aria-hidden="true">
                                <i class="fas fa-shield-alt"></i>
                            </span>

                            <div>
                                <strong>Secure access</strong>
                                <span>Protected administrative environment</span>
                            </div>
                        </div>

                        <div class="auth-feature">
                            <span class="auth-feature__icon" aria-hidden="true">
                                <i class="fas fa-chart-line"></i>
                            </span>

                            <div>
                                <strong>Business insights</strong>
                                <span>Everything important in one place</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="auth-showcase__footer">
                    <span>&copy; {{ now()->year }} {{ config('app.name') }}</span>
                    <span>Authorized personnel only</span>
                </div>
            </aside>

            <div class="auth-form-panel">
                <div class="auth-mobile-brand">
                    <span class="auth-brand__mark" aria-hidden="true">
                        <i class="fas fa-crown"></i>
                    </span>

                    <span>{{ config('app.name', 'Administration') }}</span>
                </div>

                <div class="auth-form-wrapper">
                    <header class="auth-form-header">
                        <span class="auth-form-header__badge">
                            <i
                                class="@yield('auth_badge_icon', 'fas fa-lock')"
                                aria-hidden="true"
                            ></i>

                            @yield('auth_badge', 'Secure access')
                        </span>

                        <h2 id="@yield('auth_heading_id', 'auth-heading')">
                            @yield('auth_heading')
                        </h2>

                        <p>@yield('auth_description')</p>
                    </header>

                    @yield('auth_content')

                    <div class="auth-security-note">
                        <i class="fas fa-shield-alt" aria-hidden="true"></i>

                        <span>
                            Your connection is secured and your information is
                            handled privately.
                        </span>
                    </div>
                </div>

                <footer class="auth-form-footer">
                    <span>
                        &copy; {{ now()->year }} {{ config('app.name') }}
                    </span>

                    <span>Admin Portal</span>
                </footer>
            </div>
        </section>
    </main>
@stop

@section('adminlte_js')
    @vite('Modules/Admin/resources/assets/js/auth-login.js')
    @stack('auth_js')
@stop

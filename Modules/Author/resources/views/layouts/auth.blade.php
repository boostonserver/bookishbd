@extends('adminlte::master')

@php
    $siteName = config('app.name', 'Granthobazar');
    $hasLogoFile = file_exists(public_path('images/logo.png')) || file_exists(public_path('images/logo.svg'));
    $logoUrl = file_exists(public_path('images/logo.png'))
        ? asset('images/logo.png')
        : asset('images/logo.svg');
@endphp

@section('title')
    @yield('page_title', 'লেখক লগইন') - {{ $siteName }}
@stop

@section('classes_body', 'hold-transition customer-auth-body')

@section('adminlte_css')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@300;400;500;600;700&family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    @vite('Modules/Customer/resources/assets/css/customer-golden.css')
    <style>
        .customer-auth-body {
            font-family: 'Hind Siliguri', -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif !important;
        }
        .customer-auth-showcase h1,
        .customer-auth-header h2 {
            font-family: 'Hind Siliguri', sans-serif !important;
        }
        .customer-auth-brand-logo {
            max-height: 48px;
            width: auto;
            object-fit: contain;
        }
    </style>
    @stack('author_auth_css')
@stop

@section('body')
    <main class="customer-auth-shell">
        <div class="customer-auth-orb customer-auth-orb--one" aria-hidden="true"></div>
        <div class="customer-auth-orb customer-auth-orb--two" aria-hidden="true"></div>

        <section class="customer-auth-card" aria-labelledby="auth-heading">
            <aside class="customer-auth-showcase">
                <div class="customer-auth-showcase__grid" aria-hidden="true"></div>

                <div class="customer-auth-showcase__content">
                    <a href="{{ url('/') }}" class="customer-auth-brand" style="display: flex; align-items: center; text-decoration: none;" aria-label="{{ $siteName }} home">
                        @if ($hasLogoFile)
                            <img src="{{ $logoUrl }}" alt="{{ $siteName }}" class="customer-auth-brand-logo" style="height: 46px; width: auto; max-width: 230px; object-fit: contain; display: block;" />
                        @else
                            <div style="width: 38px; height: 38px; border-radius: 9999px; background: linear-gradient(135deg, #C9A84C, #E8C96A); display: flex; align-items: center; justify-content: center; font-family: 'Playfair Display', serif; color: #12100E; font-weight: 900; font-size: 18px;">
                                B
                            </div>
                            <span style="font-family: 'Playfair Display', serif; font-weight: 700; font-size: 20px; color: #FAF5EA; margin-left: 8px;">
                                Grantho<span style="color: #E8C96A;">bazar</span>
                            </span>
                        @endif
                    </a>

                    <div class="customer-auth-showcase__message">
                        <span class="customer-auth-eyebrow">@yield('showcase_eyebrow', 'লেখক পোর্টাল')</span>
                        <h1>@yield('showcase_heading', 'আপনার পাঠক সমাজ, বই ও বিক্রির হিসাব এক জায়গায়।')</h1>
                        <p>
                            @yield('showcase_description', 'আপনার রচিত ও অনূদিত বইয়ের পাঠক প্রতিক্রিয়া, ফলোয়ার সংখ্যা এবং বিক্রিত কপির হিসাব দেখুন।')
                        </p>
                    </div>

                    <div class="customer-auth-benefits">
                        @yield('showcase_benefits')
                    </div>
                </div>

                <footer class="customer-auth-showcase__footer">
                    <span>&copy; {{ now()->year }} {{ $siteName }}</span>
                    <span>@yield('showcase_footer_tag', 'লেখক ও অনুবাদক হাব')</span>
                </footer>
            </aside>

            <div class="customer-auth-panel">
                <a href="{{ url('/') }}" class="customer-auth-mobile-brand">
                    @if ($hasLogoFile)
                        <img src="{{ $logoUrl }}" alt="{{ $siteName }}" class="customer-auth-brand-logo" style="height: 38px; width: auto; max-width: 200px; object-fit: contain; display: block;" />
                    @else
                        <span style="font-family: 'Playfair Display', serif; font-weight: 700; font-size: 18px; color: #FAF5EA;">
                            Grantho<span style="color: #E8C96A;">bazar</span>
                        </span>
                    @endif
                </a>

                <div class="customer-auth-panel__inner">
                    <header class="customer-auth-header">
                        <span class="customer-auth-header__badge">
                            <i class="@yield('auth_icon', 'fas fa-pen-nib')" aria-hidden="true"></i>
                            @yield('auth_badge', 'নিরাপদ লেখক লগইন')
                        </span>
                        <h2 id="auth-heading">@yield('auth_heading', 'স্বাগতম প্রিয় লেখক')</h2>
                        <p>@yield('auth_description', 'আপনার লেখক ড্যাশবোর্ডে প্রবেশ করতে লগইন করুন।')</p>
                    </header>

                    @if (session('status'))
                        <div class="customer-alert customer-alert--success" role="status">
                            <i class="fas fa-check-circle" aria-hidden="true"></i>
                            <div>{{ session('status') }}</div>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="customer-alert customer-alert--danger" role="alert" aria-live="polite">
                            <i class="fas fa-exclamation-circle" aria-hidden="true"></i>
                            <div>
                                <strong>প্রদত্ত তথ্যে কিছু ভুল রয়েছে</strong>
                                <p class="mb-0">দয়া করে সঠিক তথ্য দিয়ে পুনরায় চেষ্টা করুন।</p>
                            </div>
                        </div>
                    @endif

                    @yield('auth_content')
                </div>

                <footer class="customer-auth-panel__footer">
                    <span>&copy; {{ now()->year }} {{ $siteName }}</span>
                    <span>@yield('panel_footer_tag', 'নিরাপদ লেখক প্রবেশাধিকার')</span>
                </footer>
            </div>
        </section>
    </main>
@stop

@section('adminlte_js')
    @vite('Modules/Customer/resources/assets/js/customer-golden.js')
    @stack('author_auth_js')
@stop

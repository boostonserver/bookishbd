@extends('adminlte::master')

@section('title')
    @yield('page_title', 'গ্রাহক অ্যাকাউন্ট') - {{ $siteName }}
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
            background: #FAF7F2 !important;
        }
        .customer-auth-shell {
            background:
                radial-gradient(circle at 85% 12%, rgba(217, 173, 76, 0.12), transparent 32rem),
                radial-gradient(circle at 10% 90%, rgba(189, 140, 47, 0.08), transparent 35rem),
                #FAF7F2 !important;
        }
        .customer-auth-card {
            background: #FAF7F2 !important;
            border: 1px solid rgba(114, 80, 29, 0.12) !important;
            box-shadow: 0 16px 45px rgba(42, 32, 16, 0.08) !important;
        }
        .customer-auth-panel {
            background:
                radial-gradient(circle at 50% 0%, rgba(255, 252, 245, 0.95), rgba(250, 247, 242, 0.98) 65%),
                #FAF7F2 !important;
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
        @media (max-width: 991.98px) {
            .customer-auth-shell,
            .customer-auth-card,
            .customer-auth-panel {
                background:
                    radial-gradient(circle at 50% 4%, rgba(236, 203, 121, 0.16), transparent 28rem),
                    #FAF7F2 !important;
            }
            .customer-auth-mobile-brand {
                display: flex !important;
                justify-content: center !important;
                align-items: center !important;
                text-align: center !important;
                margin: 0 auto 1.75rem auto !important;
                width: 100% !important;
                max-width: 340px !important;
                background: radial-gradient(circle at 50% 50%, rgba(201, 168, 76, 0.12), transparent 70%), #181512 !important;
                border: 1.5px solid #C9A84C !important;
                border-radius: 16px !important;
                padding: 12px 24px !important;
                box-shadow: 0 8px 24px rgba(0, 0, 0, 0.18), 0 2px 8px rgba(201, 168, 76, 0.15) !important;
                text-decoration: none !important;
                transition: all 0.22s ease !important;
            }
            .customer-auth-mobile-brand:hover {
                border-color: #E8C96A !important;
                box-shadow: 0 10px 28px rgba(201, 168, 76, 0.28) !important;
                transform: translateY(-2px) !important;
            }
            .customer-auth-mobile-brand .customer-auth-brand-logo {
                height: 48px !important;
                max-height: 54px !important;
                width: auto !important;
                max-width: 250px !important;
                object-fit: contain !important;
                display: block !important;
                margin: 0 auto !important;
            }
        }
        @media (min-width: 992px) {
            .customer-auth-mobile-brand {
                display: none !important;
            }
        }
    </style>
    @stack('customer_css')
@stop

@section('body')
    <main class="customer-auth-shell">
        <div class="customer-auth-orb customer-auth-orb--one" aria-hidden="true"></div>
        <div class="customer-auth-orb customer-auth-orb--two" aria-hidden="true"></div>

        <section class="customer-auth-card" aria-labelledby="customer-auth-heading">
            <aside class="customer-auth-showcase">
                <div class="customer-auth-showcase__grid" aria-hidden="true"></div>

                <div class="customer-auth-showcase__content">
                    <a href="{{ url('/') }}" class="customer-auth-brand" style="display: flex; align-items: center; text-decoration: none;" aria-label="{{ $siteName }} home">
                        @if ($logoUrl)
                            <img src="{{ image_thumb($logoUrl, 260, 70, 85, 'webp') }}" alt="{{ $siteName }}" class="customer-auth-brand-logo" style="height: 46px; width: auto; max-width: 230px; object-fit: contain; display: block;" />
                        @else
                            <div style="width: 38px; height: 38px; border-radius: 9999px; background: linear-gradient(135deg, #C9A84C, #E8C96A); display: flex; align-items: center; justify-content: center; font-family: 'Playfair Display', serif; color: #12100E; font-weight: 900; font-size: 18px;">
                                B
                            </div>
                            @php
                                $parts = explode(' ', $siteName);
                                $last = array_pop($parts);
                            @endphp

                            <span style="font-family: 'Playfair Display', serif; font-weight: 700; font-size: 20px; color: #FAF5EA; margin-left: 8px;">
                                {{ implode(' ', $parts) }}
                                <span style="color: #E8C96A;">{{ $last }}</span>
                            </span>
                        @endif
                    </a>

                    <div class="customer-auth-showcase__message">
                        <span class="customer-auth-eyebrow">গ্রাহক অ্যাকাউন্ট</span>
                        <h1>আপনার বই, অর্ডার ও সকল পছন্দ এক সুরক্ষিত স্থানে।</h1>
                        <p>
                            অর্ডার ট্র্যাকিং, সেভ করা ঠিকানা, অ্যাকাউন্টের নিরাপত্তা এবং বিশেষ ছাড়ের সুবিধাগুলো সহজে উপভোগ করুন।
                        </p>
                    </div>

                    <div class="customer-auth-benefits">
                        <div class="customer-auth-benefit">
                            <span aria-hidden="true"><i class="fas fa-shield-alt"></i></span>
                            <div>
                                <strong>সুরক্ষিত এক্সেস</strong>
                                <small>নিরাপদ সেশন ও অ্যাকাউন্ট নিয়ন্ত্রণ</small>
                            </div>
                        </div>
                        <div class="customer-auth-benefit">
                            <span aria-hidden="true"><i class="fas fa-box-open"></i></span>
                            <div>
                                <strong>অর্ডার ট্র্যাকিং</strong>
                                <small>এক ড্যাশবোর্ড থেকেই সব অর্ডার পর্যবেক্ষণ</small>
                            </div>
                        </div>
                    </div>
                </div>

                <footer class="customer-auth-showcase__footer">
                    <span>&copy; {{ now()->year }} {{ $siteName }}</span>
                    <span>প্রাইভেট গ্রাহক পোর্টাল</span>
                </footer>
            </aside>

            <div class="customer-auth-panel">
                <a href="{{ url('/') }}" class="customer-auth-mobile-brand">
                    @if ($logoUrl)
                        <img src="{{ image_thumb($logoUrl, 260, 70, 85, 'webp') }}" alt="{{ $siteName }}" class="customer-auth-brand-logo" style="height: 48px; width: auto; max-width: 250px; object-fit: contain; display: block; margin: 0 auto;" />
                    @else
                        <div style="width: 38px; height: 38px; border-radius: 9999px; background: linear-gradient(135deg, #C9A84C, #E8C96A); display: flex; align-items: center; justify-content: center; font-family: 'Playfair Display', serif; color: #12100E; font-weight: 900; font-size: 18px;">
                            B
                        </div>
                        @php
                            $parts = explode(' ', $siteName);
                            $last = array_pop($parts);
                        @endphp

                        <span style="font-family: 'Playfair Display', serif; font-weight: 700; font-size: 20px; color: #FAF5EA; margin-left: 10px;">
                            {{ implode(' ', $parts) }}
                            <span style="color: #E8C96A;">{{ $last }}</span>
                        </span>
                    @endif
                </a>

                <div class="customer-auth-panel__inner">
                    <header class="customer-auth-header">
                        <span class="customer-auth-header__badge">
                            <i class="@yield('auth_icon', 'fas fa-user-lock')" aria-hidden="true"></i>
                            @yield('auth_badge', 'নিরাপদ অ্যাকাউন্ট')
                        </span>
                        <h2 id="customer-auth-heading">@yield('auth_heading')</h2>
                        <p>@yield('auth_description')</p>
                    </header>

                    @if (session('status') && session('status') !== 'verification-link-sent')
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
                    <span>নিরাপদ গ্রাহক প্রবেশাধিকার</span>
                </footer>
            </div>
        </section>
    </main>
@stop

@section('adminlte_js')
    @vite('Modules/Customer/resources/assets/js/customer-golden.js')
    @stack('customer_js')
@stop

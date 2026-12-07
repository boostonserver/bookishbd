<footer class="bb-footer">
    @if (filter_var(setting('footer_trust_bar_enabled', true), FILTER_VALIDATE_BOOLEAN))
    <!-- Top Trust Bar -->
    <div class="bb-footer-trust-bar">
        <div class="max-w-[1250px] mx-auto grid grid-cols-2 md:grid-cols-4 gap-4 sm:gap-6">
            <div class="bb-trust-item">
                <div class="bb-trust-icon flex items-center justify-center">
                    <svg class="h-6 w-6 text-[#E8C96A]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="1" y="3" width="15" height="13"/>
                        <polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/>
                        <circle cx="5.5" cy="18.5" r="2.5"/>
                        <circle cx="18.5" cy="18.5" r="2.5"/>
                    </svg>
                </div>
                <div class="bb-trust-text">
                    <span class="bb-trust-title">{{ setting('footer_trust_1_title', 'দ্রুত ডেলিভারি') }}</span>
                    <span class="bb-trust-subtitle">{{ setting('footer_trust_1_subtitle', 'সারা দেশে দ্রুততম সময়ে পৌঁছে দেওয়া হয়') }}</span>
                </div>
            </div>

            <div class="bb-trust-item">
                <div class="bb-trust-icon flex items-center justify-center">
                    <svg class="h-6 w-6 text-[#E8C96A]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                        <path d="M9 12l2 2 4-4"/>
                    </svg>
                </div>
                <div class="bb-trust-text">
                    <span class="bb-trust-title">{{ setting('footer_trust_2_title', '১০০% আসল বই') }}</span>
                    <span class="bb-trust-subtitle">{{ setting('footer_trust_2_subtitle', 'সরাসরি প্রকাশনী থেকে সংগৃহীত খাঁটি বই') }}</span>
                </div>
            </div>

            <div class="bb-trust-item">
                <div class="bb-trust-icon flex items-center justify-center">
                    <svg class="h-6 w-6 text-[#E8C96A]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="1" y="4" width="22" height="16" rx="2" ry="2"/>
                        <line x1="1" y1="10" x2="23" y2="10"/>
                    </svg>
                </div>
                <div class="bb-trust-text">
                    <span class="bb-trust-title">{{ setting('footer_trust_3_title', 'নিরাপদ পেমেন্ট') }}</span>
                    <span class="bb-trust-subtitle">{{ setting('footer_trust_3_subtitle', 'বিকাশ, নগদ ও কার্ডে ১০০% সিকিউর পে') }}</span>
                </div>
            </div>

            <div class="bb-trust-item">
                <div class="bb-trust-icon flex items-center justify-center">
                    <svg class="h-6 w-6 text-[#E8C96A]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <polyline points="23 4 23 10 17 10"/>
                        <polyline points="1 20 1 14 7 14"/>
                        <path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"/>
                    </svg>
                </div>
                <div class="bb-trust-text">
                    <span class="bb-trust-title">{{ setting('footer_trust_4_title', 'সহজ রিটার্ন') }}</span>
                    <span class="bb-trust-subtitle">{{ setting('footer_trust_4_subtitle', 'কোনো ত্রুটি পেলে দ্রুত পরিবর্তনের সুযোগ') }}</span>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Main Footer Columns -->
    <div class="bb-footer-main">
        <div class="max-w-[1250px] mx-auto grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 md:gap-10">
            <!-- Brand Column -->
            <div class="space-y-4">
                <div class="flex items-center">
                    @if ($logoUrl)
                        <img src="{{ image_thumb($logoUrl, 260, 70, 80, 'webp') }}" alt="{{ $siteName }}" width="180" height="48" loading="lazy" decoding="async" class="h-10 md:h-12 w-auto max-w-[200px] object-contain drop-shadow-md" />
                    @else
                        <div class="flex items-center space-x-2">
                            <div class="w-8 h-8 rounded-lg bg-gradient-to-tr from-[#C9A84C] to-[#E8C96A] flex items-center justify-center font-serif text-[#12100E] font-bold text-base shadow-sm">
                                B
                            </div>
                            <span class="font-serif font-bold text-lg tracking-tight text-white">GRANTHO<span class="text-[#C9A84C]">BAZAR</span></span>
                        </div>
                    @endif
                </div>

                <p class="bb-footer-about">
                    {{ setting('footer_about_text', 'বাংলাদেশের সেরা ও নির্ভরযোগ্য বইয়ের ই-কমার্স প্ল্যাটফর্ম। বিশুদ্ধ জ্ঞান ও আত্মশুদ্ধির পথচলায় গ্রন্থবাজার সবসময় আপনার পাশে।') }}
                </p>

                <!-- Social Links -->
                <div class="flex items-center gap-3 pt-2">
                    @if (setting('social_facebook_url', 'https://facebook.com'))
                        <a href="{{ setting('social_facebook_url', 'https://facebook.com') }}" target="_blank" rel="noopener" class="bb-social-link" title="Facebook" aria-label="Granthobazar Facebook Page">
                            <svg width="15" height="15" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                        </a>
                    @endif
                    @if (setting('social_youtube_url', 'https://youtube.com'))
                        <a href="{{ setting('social_youtube_url', 'https://youtube.com') }}" target="_blank" rel="noopener" class="bb-social-link" title="YouTube" aria-label="Granthobazar YouTube Channel">
                            <svg width="15" height="15" fill="currentColor" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                        </a>
                    @endif
                    @if (setting('social_whatsapp_url', 'https://wa.me/8801338710422'))
                        <a href="{{ setting('social_whatsapp_url', 'https://wa.me/8801338710422') }}" target="_blank" rel="noopener" class="bb-social-link" title="WhatsApp" aria-label="Granthobazar WhatsApp Support">
                            <svg width="15" height="15" fill="currentColor" viewBox="0 0 24 24"><path d="M12.031 0C5.394 0 0 5.394 0 12.031c0 2.124.553 4.197 1.603 6.016L.068 23.932l6.046-1.586a11.977 11.977 0 0 0 5.917 1.558h.005c6.632 0 12.026-5.394 12.026-12.031 0-3.214-1.252-6.234-3.525-8.508A11.948 11.948 0 0 0 12.031 0zm0 22.023h-.004a10.003 10.003 0 0 1-5.099-1.396l-.366-.217-3.791.995 1.012-3.696-.238-.379a9.98 9.98 0 0 1-1.536-5.3C2.01 6.504 6.505 2.01 12.03 2.01c2.674 0 5.187 1.042 7.078 2.934 1.89 1.892 2.93 4.406 2.93 7.087 0 5.525-4.495 10.02-10.007 10.02z"/></svg>
                        </a>
                    @endif
                    @if (setting('social_instagram_url'))
                        <a href="{{ setting('social_instagram_url') }}" target="_blank" rel="noopener" class="bb-social-link" title="Instagram" aria-label="Granthobazar Instagram Profile">
                            <svg width="15" height="15" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                        </a>
                    @endif
                    @if (setting('social_twitter_url'))
                        <a href="{{ setting('social_twitter_url') }}" target="_blank" rel="noopener" class="bb-social-link" title="Twitter" aria-label="Granthobazar Twitter Profile">
                            <svg width="15" height="15" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                        </a>
                    @endif
                </div>
            </div>

            <!-- Quick Links -->
            <div class="space-y-3">
                <h4 class="bb-footer-heading">{{ setting('footer_col2_title', 'দ্রুত লিঙ্কসমূহ') }}</h4>
                @php
                    $footerMenu1 = app(\App\Services\Menu\MenuService::class)->getMenuByLocation('footer_1');
                @endphp
                @if ($footerMenu1 && $footerMenu1->rootItems->isNotEmpty())
                    <ul class="bb-footer-links">
                        @foreach ($footerMenu1->rootItems as $menuItem)
                            <li>
                                <a href="{{ $menuItem->resolved_url }}" target="{{ $menuItem->target ?? '_self' }}">
                                    {{ $menuItem->title }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <ul class="bb-footer-links">
                        <li><a href="{{ route('categories.index') }}">বইয়ের বিষয় ও ক্যাটাগরি</a></li>
                        <li><a href="{{ route('offers.index') }}">আজকের বিশেষ অফার ও কম্বো</a></li>
                        <li><a href="{{ route('preorders.index') }}">আসন্ন বইয়ের প্রি-অর্ডার</a></li>
                        <li><a href="{{ route('authors.index') }}">জনপ্রিয় লেখকগণের তালিকা</a></li>
                        <li><a href="{{ route('products.index') }}">সকল বইয়ের সংগ্রহ</a></li>
                    </ul>
                @endif
            </div>

            <!-- Customer Service -->
            <div class="space-y-3">
                <h4 class="bb-footer-heading">{{ setting('footer_col3_title', 'গ্রাহক সেবা ও সহায়তা') }}</h4>
                @php
                    $footerMenu2 = app(\App\Services\Menu\MenuService::class)->getMenuByLocation('footer_2');
                    $footerPhone = setting('footer_support_phone', setting('support_phone', '০১৩৩৮-৭১০৪২২'));
                    $footerPhoneClean = preg_replace('/[^0-9+]/', '', $footerPhone) ?: '+8801338710422';
                    $footerEmail = setting('footer_support_email', setting('support_email', 'support@granthobazar.com'));
                @endphp
                <ul class="bb-footer-links">
                    @if ($footerMenu2 && $footerMenu2->rootItems->isNotEmpty())
                        @foreach ($footerMenu2->rootItems as $menuItem)
                            <li>
                                <a href="{{ $menuItem->resolved_url }}" target="{{ $menuItem->target ?? '_self' }}">
                                    {{ $menuItem->title }}
                                </a>
                            </li>
                        @endforeach
                    @else
                        <li><a href="{{ route('orders.track') }}">লাইভ অর্ডার ট্র্যাকিং</a></li>
                        <li><a href="{{ auth('customer')->check() ? route('customer.account.profile.edit') : route('customer.login') }}">আমার প্রোফাইল ও অর্ডার হিস্ট্রি</a></li>
                    @endif
                    <li>
                        <a href="tel:{{ $footerPhoneClean }}" class="flex items-center gap-2 text-[#E8C96A]">
                            <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                            <span>হটলাইন: {{ $footerPhone }}</span>
                        </a>
                    </li>
                    <li>
                        <a href="mailto:{{ $footerEmail }}" class="flex items-center gap-2">
                            <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
                            <span>{{ $footerEmail }}</span>
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Payment & Delivery Partners -->
            <div class="space-y-3">
                <h4 class="bb-footer-heading">{{ setting('footer_payment_title', 'পেমেন্ট ও ডেলিভারি পার্টনার') }}</h4>
                <p class="text-[12.5px] text-[#D8CDC0] leading-relaxed">
                    {{ setting('footer_payment_text', 'বিকাশ, নগদ, রকেট, ডেবিট/ক্রেডিট কার্ড এবং ক্যাশ অন ডেলিভারির মাধ্যমে সারাদেশে নিরাপদ হোম ডেলিভারি।') }}
                </p>

                <div class="flex flex-wrap gap-2 pt-1">
                    <span class="bb-pay-pill bb-pay-bkash">bKash</span>
                    <span class="bb-pay-pill bb-pay-nagad">Nagad</span>
                    <span class="bb-pay-pill bb-pay-rocket">Rocket</span>
                    <span class="bb-pay-pill bb-pay-card">VISA / Master</span>
                    <span class="bb-pay-pill bb-pay-cod">ক্যাশ অন ডেলিভারি</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom Copyright & Legal Links -->
    <div class="bb-footer-bottom">
        <div class="max-w-[1250px] mx-auto flex flex-col sm:flex-row justify-between items-center gap-3">
            @php
                $copyrightRaw = setting('footer_copyright_text', '© {year} <strong>Granthobazar</strong>. সর্বস্বত্ব সংরক্ষিত।');
                $copyrightFormatted = str_replace('{year}', date('Y'), $copyrightRaw);
            @endphp
            <p class="bb-footer-copy">
                {!! $copyrightFormatted !!}
            </p>

            @if (filter_var(setting('footer_policy_links_enabled', true), FILTER_VALIDATE_BOOLEAN))
            <div class="flex items-center gap-4 text-[12px] text-[#C4B7A6]">
                <a href="{{ route('pages.terms') }}" class="text-[#D6CBC0] hover:text-[#F0D27A] transition-colors js-policy-modal-trigger" data-policy-type="terms">শর্তাবলী ও নিয়মাবলী</a>
                <span class="text-white/30">•</span>
                <a href="{{ route('pages.privacy') }}" class="text-[#D6CBC0] hover:text-[#F0D27A] transition-colors js-policy-modal-trigger" data-policy-type="privacy">গোপনীয়তা নীতি</a>
                <span class="text-white/30">•</span>
                <a href="{{ route('pages.returns') }}" class="text-[#D6CBC0] hover:text-[#F0D27A] transition-colors js-policy-modal-trigger" data-policy-type="returns">রিটার্ন ও রিফান্ড পলিসি</a>
            </div>
            @endif
        </div>
    </div>

    <!-- Instant Luxury Policy Modal -->
    <div id="bb-policy-modal" class="fixed inset-0 z-[999999] hidden items-center justify-center p-4 bg-black/60 backdrop-blur-sm" role="dialog" aria-modal="true" aria-hidden="true">
        <div class="relative w-full max-w-2xl overflow-hidden rounded-3xl border border-[#C9A84C] bg-white shadow-2xl transition-all">
            <!-- Modal Header -->
            <div class="flex items-center justify-between border-b border-[#EFE8DC] bg-[#FAF8F5] px-6 py-4">
                <div class="flex items-center gap-2.5">
                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-[#181512] text-[#E8C96A] text-sm font-bold shadow-xs">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m16 16 3-8 3 8c-.87.65-1.92 1-3 1s-2.13-.35-3-1Z"></path>
                            <path d="m2 16 3-8 3 8c-.87.65-1.92 1-3 1s-2.13-.35-3-1Z"></path>
                            <path d="M7 21h10"></path>
                            <path d="M12 3v18"></path>
                            <path d="M3 7h2c2 0 5-1 7-2 2 1 5 2 7 2h2"></path>
                        </svg>
                    </span>
                    <h3 id="bb-policy-modal-title" class="font-sans text-lg font-bold text-[#181512]">
                        নীতিমালা ও শর্তাবলী
                    </h3>
                </div>
                <button type="button" id="close-policy-modal-btn" class="flex h-8 w-8 items-center justify-center rounded-full text-gray-400 hover:bg-[#FAF0D8] hover:text-[#181512] transition" aria-label="বন্ধ করুন">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                </button>
            </div>

            <!-- Modal Tabs -->
            <div class="flex border-b border-[#EFE8DC] bg-[#FAF5EA]/50 px-6 pt-2">
                <button type="button" class="bb-policy-tab-btn active px-4 py-2.5 text-xs font-bold text-[#8C6314] border-b-2 border-[#C9A84C] transition" data-target="terms">
                    শর্তাবলী ও নিয়মাবলী
                </button>
                <button type="button" class="bb-policy-tab-btn px-4 py-2.5 text-xs font-semibold text-[#6B5E4D] hover:text-[#181512] transition" data-target="privacy">
                    গোপনীয়তা নীতি
                </button>
                <button type="button" class="bb-policy-tab-btn px-4 py-2.5 text-xs font-semibold text-[#6B5E4D] hover:text-[#181512] transition" data-target="returns">
                    রিটার্ন ও রিফান্ড
                </button>
            </div>

            <!-- Modal Body -->
            <div id="bb-policy-modal-body" class="max-h-[60vh] overflow-y-auto p-6 text-sm text-[#3E342A] leading-relaxed">
                <div class="flex items-center justify-center py-10 text-muted">
                    <div class="spinner-border text-[#C9A84C]" role="status"></div>
                    <span class="ml-2 font-bold text-xs">লোড হচ্ছে...</span>
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="flex items-center justify-between border-t border-[#EFE8DC] bg-[#FAF8F5] px-6 py-3.5">
                <a id="bb-policy-modal-full-link" href="{{ route('pages.terms') }}" target="_blank" class="text-xs font-bold text-[#8C6314] hover:underline flex items-center gap-1">
                    <span>সম্পূর্ণ পৃষ্ঠা আলাদা ট্যাবে দেখুন</span>
                    <span>→</span>
                </a>
                <button type="button" id="bb-policy-modal-close-action" class="rounded-full border border-[#DFCEB4] bg-white px-5 py-1.5 text-xs font-bold text-[#181512] hover:bg-[#FAF5EA] transition shadow-2xs">
                    বন্ধ করুন
                </button>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const modal = document.getElementById('bb-policy-modal');
            const modalTitle = document.getElementById('bb-policy-modal-title');
            const modalBody = document.getElementById('bb-policy-modal-body');
            const modalFullLink = document.getElementById('bb-policy-modal-full-link');
            const closeBtn = document.getElementById('close-policy-modal-btn');
            const closeActionBtn = document.getElementById('bb-policy-modal-close-action');
            const tabBtns = document.querySelectorAll('.bb-policy-tab-btn');

            const policyUrls = {
                terms: '{{ route('pages.terms') }}',
                privacy: '{{ route('pages.privacy') }}',
                returns: '{{ route('pages.returns') }}'
            };

            const policyCache = {};

            function loadPolicy(type) {
                tabBtns.forEach(btn => {
                    const isActive = btn.dataset.target === type;
                    btn.classList.toggle('active', isActive);
                    btn.classList.toggle('border-b-2', isActive);
                    btn.classList.toggle('border-[#C9A84C]', isActive);
                    btn.classList.toggle('text-[#8C6314]', isActive);
                    btn.classList.toggle('font-bold', isActive);
                    btn.classList.toggle('text-[#6B5E4D]', !isActive);
                });

                if (modalFullLink) {
                    modalFullLink.href = policyUrls[type] || '{{ route('pages.terms') }}';
                }

                if (policyCache[type]) {
                    renderPolicyData(policyCache[type]);
                    return;
                }

                modalBody.innerHTML = '<div class="py-12 text-center text-xs text-[#8C7E6D]">লোড হচ্ছে...</div>';

                fetch('/api/policies/' + type)
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            policyCache[type] = data;
                            renderPolicyData(data);
                        } else {
                            modalBody.innerHTML = '<div class="py-8 text-center text-xs text-red-600">তথ্য লোড করা সম্ভব হয়নি।</div>';
                        }
                    })
                    .catch(() => {
                        modalBody.innerHTML = '<div class="py-8 text-center text-xs text-red-600">সার্ভার সংযোগে ত্রুটি হয়েছে।</div>';
                    });
            }

            function renderPolicyData(data) {
                if (modalTitle) modalTitle.textContent = data.title;
                modalBody.innerHTML = '<div class="bb-page-body">' + (data.content || '<p>কোনো তথ্য পাওয়া যায়নি।</p>') + '</div>';
            }

            function openPolicyModal(type) {
                if (!modal) return;
                modal.classList.remove('hidden');
                modal.classList.add('flex');
                document.body.style.overflow = 'hidden';
                loadPolicy(type || 'terms');
            }

            function closePolicyModal() {
                if (!modal) return;
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                document.body.style.overflow = '';
            }

            document.querySelectorAll('.js-policy-modal-trigger').forEach(trigger => {
                trigger.addEventListener('click', function (e) {
                    // If not modifier key (e.g. ctrl+click for new tab)
                    if (!e.ctrlKey && !e.metaKey && !e.shiftKey) {
                        e.preventDefault();
                        const type = this.dataset.policyType || 'terms';
                        openPolicyModal(type);
                    }
                });
            });

            tabBtns.forEach(btn => {
                btn.addEventListener('click', function () {
                    loadPolicy(this.dataset.target);
                });
            });

            closeBtn?.addEventListener('click', closePolicyModal);
            closeActionBtn?.addEventListener('click', closePolicyModal);
            modal?.addEventListener('click', function (e) {
                if (e.target === modal) closePolicyModal();
            });

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && modal && !modal.classList.contains('hidden')) {
                    closePolicyModal();
                }
            });

            window.openPolicyModal = openPolicyModal;
        });
    </script>
</footer>

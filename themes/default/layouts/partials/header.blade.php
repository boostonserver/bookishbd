@if ($announcementEnabled)
    <!-- Top Announcement Bar (Floating Centered Capsule) -->
    <div class="bb-announcement-wrapper">
        <div class="bb-announcement-bar">
            <div class="bb-announcement-left">
                <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="color: #6D4C0A; flex-shrink: 0;">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V6a2 2 0 10-2 2h2zm-7 2h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1v-2a1 1 0 011-1zm1 4h12v7a1 1 0 01-1 1H6a1 1 0 01-1-1v-7z"/>
                </svg>
                <span>{{ $announcementLeft }}</span>
            </div>

            @if ($announcementCenter)
                <div class="bb-announcement-center hidden md:flex">
                    <div class="bb-announcement-badge">
                        <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="color: #6D4C0A; flex-shrink: 0;">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h2"/>
                        </svg>
                        <span>{{ $announcementCenter }}</span>
                    </div>
                </div>
            @endif

            @if ($announcementRight)
                <div class="bb-announcement-right">
                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', $supportPhone ?? '') }}" style="color: #6D4C0A; text-decoration: none; display: flex; align-items: center; gap: 6px; font-weight: 700;">
                        <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="color: #6D4C0A; flex-shrink: 0;">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                        </svg>
                        <span>{{ $announcementRight }}</span>
                    </a>
                </div>
            @endif
        </div>
    </div>
@endif

<!-- Main Royal Navigation Header -->
<header class="bb-main-header">
    <div class="bb-header-container">
        <!-- Mobile Hamburger Button (< 768px) -->
        <button type="button" id="bb-drawer-open-btn" class="bb-hamburger-btn" aria-label="মেনু খুলুন">
            <svg width="22" height="22" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>

        <!-- Brand Logo -->
        <a href="{{ route('index') }}" class="bb-brand-logo-link" style="display: flex; align-items: center; text-decoration: none; flex-shrink: 0; min-height: 54px;">
            @if ($logoUrl)
                <img src="{{ image_thumb($logoUrl, 260, 70, 80, 'webp') }}" alt="{{ $siteName }}" class="bb-logo-img" width="200" height="54" fetchpriority="high" loading="eager" decoding="async" style="height: 54px; max-height: 60px; width: auto; max-width: 220px; object-fit: contain; object-position: left center; image-rendering: -webkit-optimize-contrast; display: block;" />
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

        <!-- Desktop Search Bar (>= 769px) -->
        <form method="GET" action="{{ route('search') }}" class="bb-search-box bb-search-desktop" role="search">
            <input type="search" name="q" value="{{ request('q') }}" maxlength="120" autocomplete="off"
                placeholder="বইয়ের নাম, লেখক অথবা বিষয় দিয়ে খুঁজুন..."
                class="bb-search-input" />
            <button type="button" class="bb-search-clear-btn" style="display: none;" aria-label="সার্চ ক্লিয়ার করুন" title="মুছে ফেলুন">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
            </button>
            <button type="submit" aria-label="Search" class="bb-search-btn">
                <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </button>
            <div class="bb-search-dropdown" style="display: none;" aria-live="polite"></div>
        </form>

        @php
            $headerCartItems = session('cart.items', []);
            $headerCartCombos = session('cart.combos', []);
            $headerCartCount = (is_array($headerCartItems) ? array_sum(array_map('intval', $headerCartItems)) : 0)
                + (is_array($headerCartCombos) ? array_sum(array_map('intval', $headerCartCombos)) : 0);
            $accountUrl = auth('customer')->check()
                ? route('customer.dashboard')
                : route('customer.login');
            $headerWishlistCount = auth('customer')->check()
                ? (int) auth('customer')->user()->wishlistProducts()->count()
                : 0;
            $wishlistUrl = auth('customer')->check()
                ? route('customer.wishlist.index')
                : route('customer.login');

            $primaryMenu = app(\App\Services\Menu\MenuService::class)->getMenuByLocation('primary_header');
            $navMenuItems = ($primaryMenu instanceof \App\Models\Menu) ? ($primaryMenu->rootItems ?? collect()) : collect();

            $getMenuIcon = static function ($item, bool $isOffer = false, int $size = 18): string {
                // If database icon is valid SVG markup or icon class, allow it
                if (! empty($item->icon) && (str_contains($item->icon, '<svg') || str_contains($item->icon, 'fa-') || str_contains($item->icon, 'bi-'))) {
                    return $item->icon;
                }

                $t = mb_strtolower($item->title ?? '', 'UTF-8');
                $u = '';
                if (is_object($item) && method_exists($item, 'formattedUrl')) {
                    $u = mb_strtolower((string) $item->formattedUrl(), 'UTF-8');
                } elseif (is_object($item) && ! empty($item->url)) {
                    $u = mb_strtolower((string) $item->url, 'UTF-8');
                }

                // 1. Offer / আজকের অফার
                if ($isOffer || str_contains($t, 'অফার') || str_contains($t, 'offer')) {
                    return '<svg width="' . $size . '" height="' . $size . '" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343A7.975 7.975 0 0120 13a7.975 7.975 0 01-2.343 5.657z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.879 16.121A3 3 0 1012.015 11L11 14H9c0 .768.293 1.536.879 2.121z"/></svg>';
                }

                // 2. Home / হোম
                if (str_contains($t, 'হোম') || str_contains($t, 'home') || $u === '/' || $u === '' || str_ends_with($u, 'granthobazar.com')  || str_ends_with($u, 'joypurhost.dev')) {
                    return '<svg width="' . $size . '" height="' . $size . '" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>';
                }

                // 3. Subjects / Categories / বইয়ের বিষয় / বিষয়
                if (str_contains($t, 'বিষয়') || str_contains($t, 'বিষয়') || str_contains($t, 'ক্যাটাগরি') || str_contains($u, 'categories') || str_contains($t, 'category') || str_contains($t, 'subject')) {
                    return '<svg width="' . $size . '" height="' . $size . '" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>';
                }

                // 4. Authors / লেখক / জনপ্রিয় লেখকগণ
                if (str_contains($t, 'লেখক') || str_contains($u, 'authors') || str_contains($t, 'author')) {
                    return '<svg width="' . $size . '" height="' . $size . '" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>';
                }

                // 5. Publishers / প্রকাশনী / প্রকাশনীসমূহ
                if (str_contains($t, 'প্রকাশনী') || str_contains($u, 'publishers') || str_contains($t, 'publisher')) {
                    return '<svg width="' . $size . '" height="' . $size . '" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>';
                }

                // 6. Pre-order / প্রি-অর্ডার
                if (str_contains($t, 'প্রি-অর্ডার') || str_contains($t, 'প্রি অর্ডার') || str_contains($u, 'pre-order') || str_contains($u, 'preorder')) {
                    return '<svg width="' . $size . '" height="' . $size . '" fill="currentColor" viewBox="0 0 24 24"><path d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>';
                }

                // 7. Track Order / অর্ডার ট্র্যাক / ট্র্যাকিং
                if (str_contains($t, 'ট্র্যাক') || str_contains($t, 'track') || str_contains($u, 'track') || str_contains($u, 'order-track')) {
                    return '<svg width="' . $size . '" height="' . $size . '" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"/></svg>';
                }

                // 8. Wishlist / পছন্দ তালিকা / উইশলিস্ট
                if (str_contains($t, 'উইশলিস্ট') || str_contains($t, 'wishlist') || str_contains($t, 'পছন্দ')) {
                    return '<svg width="' . $size . '" height="' . $size . '" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>';
                }

                // Fallback: Book / Catalog icon
                return '<svg width="' . $size . '" height="' . $size . '" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>';
            };
        @endphp

        <div class="bb-actions-group">
            <!-- Wishlist -->
            <a href="{{ $wishlistUrl }}" class="bb-action-pill" title="পছন্দ তালিকা (উইশলিস্ট)">
                <svg width="20" height="20" style="color: #E8C96A;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                </svg>
                <span class="bb-action-text">উইশলিস্ট</span>
                <span id="wishlist-counter-badge" class="bb-cart-badge js-wishlist-count" style="{{ $headerWishlistCount > 0 ? '' : 'display: none;' }}">
                    {{ $headerWishlistCount }}
                </span>
            </a>

            <!-- Shopping Bag -->
            <button type="button" data-cart-open aria-controls="cart-drawer" aria-haspopup="dialog" class="bb-action-pill" title="শপিং ব্যাগ">
                <svg width="20" height="20" style="color: #E8C96A;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                </svg>
                <span class="bb-action-text">শপিং ব্যাগ</span>
                <span id="cart-counter-badge" data-cart-count aria-live="polite" class="bb-cart-badge">
                    {{ $headerCartCount }}
                </span>
            </button>

            <!-- User Account -->
            @if (auth('customer')->check())
                @php
                    $customerUser = auth('customer')->user();
                @endphp
                <div class="bb-user-dropdown-wrap">
                    <button type="button" class="bb-action-pill bb-user-dropdown-btn" aria-haspopup="true" aria-expanded="false" title="My Account">
                        <svg width="20" height="20" style="color: #E8C96A;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        <span class="bb-action-text" style="color: #FAF5EA;">{{ Str::limit($customerUser->name, 12) }}</span>
                        <svg class="bb-user-dropdown-caret" width="12" height="12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>

                    <div class="bb-user-menu-dropdown">
                        <div class="bb-user-menu-inner">
                            <div class="bb-user-menu-header">
                                <div class="bb-user-menu-avatar">{{ strtoupper(mb_substr($customerUser->name, 0, 1)) }}</div>
                                <div class="bb-user-menu-meta">
                                    <div class="bb-user-menu-name">{{ $customerUser->name }}</div>
                                    <div class="bb-user-menu-email">{{ $customerUser->email ?: $customerUser->phone }}</div>
                                </div>
                            </div>

                            <div class="bb-user-menu-divider"></div>

                            <a href="{{ route('customer.dashboard') }}" class="bb-user-menu-item">
                                <span class="bb-user-menu-icon">
                                    <svg width="17" height="17" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                                    </svg>
                                </span>
                                <span>Dashboard</span>
                            </a>
                            <a href="{{ route('customer.orders.index') }}" class="bb-user-menu-item">
                                <span class="bb-user-menu-icon">
                                    <svg width="17" height="17" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                    </svg>
                                </span>
                                <span>My Orders</span>
                            </a>
                            <a href="{{ route('customer.wishlist.index') }}" class="bb-user-menu-item">
                                <span class="bb-user-menu-icon">
                                    <svg width="17" height="17" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                    </svg>
                                </span>
                                <span>My Wishlist</span>
                            </a>
                            <a href="{{ route('customer.account.profile.edit') }}" class="bb-user-menu-item">
                                <span class="bb-user-menu-icon">
                                    <svg width="17" height="17" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </span>
                                <span>Profile Settings</span>
                            </a>

                            <div class="bb-user-menu-divider"></div>

                            <form method="POST" action="{{ route('customer.logout') }}" style="margin: 0;">
                                @csrf
                                <button type="submit" class="bb-user-menu-item bb-user-menu-logout" title="Log Out">
                                    <span class="bb-user-menu-icon">
                                        <svg width="17" height="17" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                                        </svg>
                                    </span>
                                    <span>Log Out</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @else
                <a href="{{ route('customer.login') }}" class="bb-action-pill" style="color: #E8C96A;" title="আমার অ্যাকাউন্ট">
                    <svg width="20" height="20" style="color: #E8C96A;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                    <span class="bb-action-text" style="color: #FAF5EA;">আমার অ্যাকাউন্ট</span>
                </a>
            @endif
        </div>
    </div>

    <!-- Mobile Full-Width Search Bar (< 768px) -->
    <div class="bb-search-mobile-wrapper">
        <form method="GET" action="{{ route('search') }}" style="position: relative; width: 100%;" role="search">
            <input type="search" name="q" value="{{ request('q') }}" maxlength="120" autocomplete="off"
                placeholder="বইয়ের নাম, লেখক অথবা বিষয় দিয়ে খুঁজুন..."
                class="bb-search-input" />
            <button type="button" class="bb-search-clear-btn" style="display: none;" aria-label="সার্চ ক্লিয়ার করুন" title="মুছে ফেলুন">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
            </button>
            <button type="submit" aria-label="Search" class="bb-search-btn">
                <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </button>
            <div class="bb-search-dropdown" style="display: none;" aria-live="polite"></div>
        </form>
    </div>

    <!-- Embedded Subnav & Dropdown Styles to Guarantee Instant Zero-Cache Rendering -->
    <style>
        .bb-subnav {
            overflow: visible !important;
        }
        .bb-subnav-links {
            overflow: visible !important;
            display: flex !important;
            align-items: center !important;
            gap: 26px !important;
        }
        .bb-subnav-dropdown {
            position: relative !important;
            display: inline-flex !important;
            align-items: center !important;
        }
        .bb-dropdown-toggle {
            cursor: pointer !important;
            display: inline-flex !important;
            align-items: center !important;
        }
        .bb-subnav-icon {
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            color: #C9A84C !important;
            flex-shrink: 0 !important;
            margin-right: 6px !important;
            transition: color 0.18s ease, transform 0.18s ease !important;
        }
        .bb-subnav-link:hover .bb-subnav-icon,
        .bb-subnav-link.active .bb-subnav-icon,
        .bb-dropdown-toggle:hover .bb-subnav-icon {
            color: #FCE694 !important;
            transform: scale(1.08) !important;
        }
        .bb-subnav-icon svg {
            width: 15px !important;
            height: 15px !important;
            display: block !important;
        }
        .bb-offer-icon {
            color: #FCE694 !important;
        }
        .bb-offer-icon svg {
            color: #FCE694 !important;
        }
        .bb-preorder-icon {
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            color: #E8C96A !important;
            flex-shrink: 0 !important;
            margin-right: 5px !important;
            transition: color 0.18s ease, transform 0.18s ease !important;
        }
        .bb-subnav-link:hover .bb-preorder-icon,
        .bb-subnav-link.active .bb-preorder-icon {
            color: #FCE694 !important;
            transform: scale(1.1) !important;
        }
        .bb-preorder-icon svg {
            width: 14px !important;
            height: 14px !important;
            display: block !important;
        }
        .bb-dropdown-icon {
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            color: #C9A84C !important;
            flex-shrink: 0 !important;
            margin-right: 6px !important;
        }
        .bb-dropdown-icon svg {
            width: 14px !important;
            height: 14px !important;
            display: block !important;
        }
        .bb-drawer-icon svg {
            width: 18px !important;
            height: 18px !important;
            display: block !important;
            color: inherit !important;
            transition: transform 0.2s ease, color 0.2s ease !important;
        }
        .bb-drawer-item:hover .bb-drawer-icon svg,
        .bb-drawer-item.active .bb-drawer-icon svg {
            color: #12100E !important;
            transform: scale(1.1) !important;
        }
        .bb-dropdown-caret {
            display: inline-block !important;
            transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1) !important;
            color: #C9A84C !important;
            margin-left: 4px !important;
        }
        .bb-subnav-dropdown:hover .bb-dropdown-caret,
        .bb-subnav-dropdown.is-open .bb-dropdown-caret {
            transform: rotate(180deg) !important;
            color: #FCE694 !important;
        }
        .bb-dropdown-menu {
            position: absolute !important;
            top: 100% !important;
            left: 0 !important;
            min-width: 220px !important;
            padding-top: 10px !important;
            z-index: 99999 !important;
            display: none !important;
            opacity: 0 !important;
            visibility: hidden !important;
            transform: translateY(8px) !important;
            transition: opacity 0.2s ease, transform 0.2s ease, visibility 0.2s ease !important;
            pointer-events: none !important;
        }
        .bb-subnav-dropdown:hover > .bb-dropdown-menu,
        .bb-subnav-dropdown:focus-within > .bb-dropdown-menu,
        .bb-subnav-dropdown.is-open > .bb-dropdown-menu {
            display: block !important;
            opacity: 1 !important;
            visibility: visible !important;
            transform: translateY(0) !important;
            pointer-events: auto !important;
        }
        .bb-dropdown-inner {
            background: linear-gradient(165deg, #1C1814 0%, #100E0C 100%) !important;
            border: 1.5px solid rgba(201, 168, 76, 0.45) !important;
            border-radius: 12px !important;
            box-shadow: 0 16px 36px rgba(0, 0, 0, 0.8), 0 0 20px rgba(201, 168, 76, 0.15) !important;
            padding: 8px !important;
            display: flex !important;
            flex-direction: column !important;
            gap: 2px !important;
            backdrop-filter: blur(12px) !important;
            -webkit-backdrop-filter: blur(12px) !important;
        }
        .bb-dropdown-item {
            display: flex !important;
            align-items: center !important;
            gap: 10px !important;
            padding: 9px 14px !important;
            border-radius: 8px !important;
            color: #E6DCB8 !important;
            font-family: 'Hind Siliguri', sans-serif !important;
            font-size: 13.5px !important;
            font-weight: 600 !important;
            text-decoration: none !important;
            white-space: nowrap !important;
            transition: all 0.18s ease !important;
            border-left: 2.5px solid transparent !important;
        }
        .bb-dropdown-item:hover,
        .bb-dropdown-item.active {
            background: linear-gradient(90deg, rgba(201, 168, 76, 0.22) 0%, rgba(201, 168, 76, 0.08) 100%) !important;
            color: #FCE694 !important;
            transform: translateX(4px) !important;
            border-left-color: #C9A84C !important;
        }
        .bb-dropdown-icon {
            font-size: 14px !important;
            line-height: 1 !important;
            flex-shrink: 0 !important;
        }
        .bb-dropdown-title {
            flex-grow: 1 !important;
        }

        /* User Account Dropdown */
        .bb-user-dropdown-wrap {
            position: relative !important;
            display: inline-block !important;
        }
        .bb-user-dropdown-btn {
            border: 1px solid rgba(201, 168, 76, 0.35) !important;
            cursor: pointer !important;
        }
        .bb-user-dropdown-caret {
            margin-left: 2px !important;
            color: #C9A84C !important;
            transition: transform 0.22s ease !important;
        }
        .bb-user-dropdown-wrap:hover .bb-user-dropdown-caret,
        .bb-user-dropdown-wrap.is-open .bb-user-dropdown-caret {
            transform: rotate(180deg) !important;
        }
        .bb-user-menu-dropdown {
            position: absolute !important;
            top: 100% !important;
            right: 0 !important;
            min-width: 250px !important;
            padding-top: 10px !important;
            z-index: 999999 !important;
            display: none !important;
            opacity: 0 !important;
            visibility: hidden !important;
            transform: translateY(6px) !important;
            transition: opacity 0.2s ease, transform 0.2s ease, visibility 0.2s ease !important;
            pointer-events: none !important;
        }
        .bb-user-dropdown-wrap:hover > .bb-user-menu-dropdown,
        .bb-user-dropdown-wrap:focus-within > .bb-user-menu-dropdown,
        .bb-user-dropdown-wrap.is-open > .bb-user-menu-dropdown {
            display: block !important;
            opacity: 1 !important;
            visibility: visible !important;
            transform: translateY(0) !important;
            pointer-events: auto !important;
        }
        .bb-user-menu-inner {
            background: linear-gradient(165deg, #1C1814 0%, #100E0C 100%) !important;
            border: 1.5px solid rgba(201, 168, 76, 0.45) !important;
            border-radius: 14px !important;
            box-shadow: 0 18px 40px rgba(0, 0, 0, 0.85), 0 0 22px rgba(201, 168, 76, 0.15) !important;
            padding: 8px !important;
            display: flex !important;
            flex-direction: column !important;
            gap: 2px !important;
            backdrop-filter: blur(14px) !important;
            -webkit-backdrop-filter: blur(14px) !important;
        }
        .bb-user-menu-header {
            display: flex !important;
            align-items: center !important;
            gap: 10px !important;
            padding: 8px 10px 10px !important;
        }
        .bb-user-menu-avatar {
            width: 36px !important;
            height: 36px !important;
            border-radius: 9999px !important;
            background: linear-gradient(135deg, #C9A84C, #E8C96A) !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            color: #12100E !important;
            font-weight: 800 !important;
            font-size: 15px !important;
            flex-shrink: 0 !important;
        }
        .bb-user-menu-meta {
            overflow: hidden !important;
        }
        .bb-user-menu-name {
            color: #FAF5EA !important;
            font-size: 13.5px !important;
            font-weight: 700 !important;
            white-space: nowrap !important;
            overflow: hidden !important;
            text-overflow: ellipsis !important;
        }
        .bb-user-menu-email {
            color: #C9A84C !important;
            font-size: 11.5px !important;
            white-space: nowrap !important;
            overflow: hidden !important;
            text-overflow: ellipsis !important;
        }
        .bb-user-menu-divider {
            height: 1px !important;
            background: rgba(201, 168, 76, 0.18) !important;
            margin: 4px 6px !important;
        }
        .bb-user-menu-item {
            display: flex !important;
            align-items: center !important;
            gap: 10px !important;
            padding: 8px 12px !important;
            border-radius: 8px !important;
            color: #E6DCB8 !important;
            font-family: 'Hind Siliguri', sans-serif !important;
            font-size: 13.5px !important;
            font-weight: 600 !important;
            text-decoration: none !important;
            white-space: nowrap !important;
            transition: all 0.18s ease !important;
            border: none !important;
            background: transparent !important;
            width: 100% !important;
            cursor: pointer !important;
            box-sizing: border-box !important;
        }
        .bb-user-menu-item:hover {
            background: rgba(201, 168, 76, 0.18) !important;
            color: #FCE694 !important;
            transform: translateX(3px) !important;
        }
        .bb-user-menu-icon {
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            width: 22px !important;
            height: 22px !important;
            color: #C9A84C !important;
            flex-shrink: 0 !important;
            transition: color 0.18s ease, transform 0.18s ease !important;
        }
        .bb-user-menu-item:hover .bb-user-menu-icon {
            color: #FCE694 !important;
            transform: scale(1.1) !important;
        }
        .bb-user-menu-icon svg {
            width: 17px !important;
            height: 17px !important;
            display: block !important;
        }
        .bb-user-menu-logout {
            color: #ff8b94 !important;
        }
        .bb-user-menu-logout:hover {
            background: rgba(220, 53, 69, 0.22) !important;
            color: #ffffff !important;
        }
        .bb-user-menu-logout .bb-user-menu-icon,
        .bb-user-menu-logout svg {
            color: #ff5263 !important;
            transition: color 0.18s ease !important;
        }
        .bb-user-menu-logout:hover .bb-user-menu-icon,
        .bb-user-menu-logout:hover svg {
            color: #ffffff !important;
        }

        /* Mobile Drawer Customer Card & Logout */
        .bb-drawer-user-card {
            margin: 6px 0 !important;
            padding: 12px !important;
            background: linear-gradient(135deg, rgba(201, 168, 76, 0.12) 0%, rgba(20, 18, 16, 0.85) 100%) !important;
            border: 1px solid rgba(201, 168, 76, 0.35) !important;
            border-radius: 12px !important;
            box-sizing: border-box !important;
        }
        .bb-drawer-user-header {
            display: flex !important;
            align-items: center !important;
            gap: 10px !important;
            margin-bottom: 10px !important;
        }
        .bb-drawer-user-avatar {
            width: 38px !important;
            height: 38px !important;
            border-radius: 9999px !important;
            background: linear-gradient(135deg, #C9A84C, #E8C96A) !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            color: #12100E !important;
            font-weight: 800 !important;
            font-size: 15px !important;
            flex-shrink: 0 !important;
        }
        .bb-drawer-user-meta {
            overflow: hidden !important;
            flex: 1 !important;
        }
        .bb-drawer-user-name {
            color: #FAF5EA !important;
            font-size: 13.5px !important;
            font-weight: 700 !important;
            white-space: nowrap !important;
            overflow: hidden !important;
            text-overflow: ellipsis !important;
        }
        .bb-drawer-user-contact {
            color: #C9A84C !important;
            font-size: 11.5px !important;
            white-space: nowrap !important;
            overflow: hidden !important;
            text-overflow: ellipsis !important;
        }
        .bb-drawer-user-links {
            display: flex !important;
            flex-direction: column !important;
            gap: 5px !important;
        }
        .bb-drawer-user-sublink {
            display: flex !important;
            align-items: center !important;
            gap: 8px !important;
            color: #E6DCB8 !important;
            font-family: 'Hind Siliguri', sans-serif !important;
            font-size: 13px !important;
            font-weight: 600 !important;
            text-decoration: none !important;
            padding: 7px 10px !important;
            border-radius: 7px !important;
            background: rgba(0, 0, 0, 0.3) !important;
            transition: all 0.2s ease !important;
        }
        .bb-drawer-user-sublink:hover {
            background: rgba(201, 168, 76, 0.22) !important;
            color: #FAF5EA !important;
            transform: translateX(3px) !important;
        }
        .bb-drawer-user-sublink-icon {
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            width: 18px !important;
            height: 18px !important;
            color: #C9A84C !important;
            flex-shrink: 0 !important;
            transition: color 0.2s ease, transform 0.2s ease !important;
        }
        .bb-drawer-user-sublink:hover .bb-drawer-user-sublink-icon {
            color: #FCE694 !important;
            transform: scale(1.08) !important;
        }
        .bb-drawer-user-sublink-icon svg {
            width: 15px !important;
            height: 15px !important;
            display: block !important;
        }
        .bb-drawer-logout-btn {
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            gap: 8px !important;
            width: 100% !important;
            border: 1px solid rgba(220, 53, 69, 0.45) !important;
            background: rgba(220, 53, 69, 0.16) !important;
            color: #ff8b94 !important;
            font-family: 'Hind Siliguri', sans-serif !important;
            font-size: 13px !important;
            font-weight: 700 !important;
            padding: 9px 12px !important;
            border-radius: 8px !important;
            cursor: pointer !important;
            transition: all 0.2s ease !important;
            box-sizing: border-box !important;
            margin-top: 4px !important;
        }
        .bb-drawer-logout-btn:hover {
            background: rgba(220, 53, 69, 0.3) !important;
            color: #ffffff !important;
            border-color: #ff5263 !important;
        }
        .bb-drawer-logout-btn svg {
            color: #ff5263 !important;
            transition: color 0.18s ease !important;
        }
        .bb-drawer-logout-btn:hover svg {
            color: #ffffff !important;
        }

        /* Mobile Navigation Drawer System */
        .bb-drawer-overlay {
            position: fixed !important;
            inset: 0 !important;
            background-color: rgba(0, 0, 0, 0.75) !important;
            backdrop-filter: blur(4px) !important;
            -webkit-backdrop-filter: blur(4px) !important;
            z-index: 999998 !important;
            opacity: 0 !important;
            visibility: hidden !important;
            pointer-events: none !important;
            transition: opacity 0.3s ease, visibility 0.3s ease !important;
        }
        .bb-drawer-overlay.active {
            opacity: 1 !important;
            visibility: visible !important;
            pointer-events: auto !important;
        }
        .bb-mobile-drawer {
            position: fixed !important;
            top: 0 !important;
            left: 0 !important;
            bottom: 0 !important;
            width: 82% !important;
            max-width: 320px !important;
            background-color: #0F0E0C !important;
            border-right: 1px solid rgba(201, 168, 76, 0.4) !important;
            box-shadow: none !important;
            z-index: 999999 !important;
            transform: translateX(-100%) !important;
            visibility: hidden !important;
            pointer-events: none !important;
            transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1), visibility 0.3s ease !important;
            display: flex !important;
            flex-direction: column !important;
            color: #FAF5EA !important;
        }
        .bb-mobile-drawer.active {
            transform: translateX(0) !important;
            visibility: visible !important;
            pointer-events: auto !important;
            box-shadow: 15px 0 40px rgba(0, 0, 0, 0.85) !important;
        }

        /* Mobile Drawer Luxury Accordion & Slim Scrollbar */
        .bb-drawer-body {
            scrollbar-width: thin !important;
            scrollbar-color: rgba(201, 168, 76, 0.35) transparent !important;
            display: flex !important;
            flex-direction: column !important;
            gap: 7px !important;
        }
        .bb-drawer-body::-webkit-scrollbar {
            width: 4px !important;
        }
        .bb-drawer-body::-webkit-scrollbar-track {
            background: transparent !important;
        }
        .bb-drawer-body::-webkit-scrollbar-thumb {
            background: rgba(201, 168, 76, 0.35) !important;
            border-radius: 9999px !important;
        }
        .bb-drawer-parent-wrap {
            display: flex !important;
            flex-direction: column !important;
            gap: 4px !important;
        }
        .bb-drawer-parent-item {
            user-select: none !important;
            -webkit-user-select: none !important;
        }
        .bb-drawer-parent-item .bb-accordion-arrow {
            transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1) !important;
        }
        .bb-drawer-parent-wrap.open .bb-accordion-arrow,
        .bb-drawer-parent-item.open .bb-accordion-arrow {
            transform: rotate(180deg) !important;
            color: #FCE694 !important;
        }
        .bb-drawer-accordion-btn {
            background: rgba(201, 168, 76, 0.12) !important;
            border: 1px solid rgba(201, 168, 76, 0.3) !important;
            color: #E8C96A !important;
            width: 32px !important;
            height: 32px !important;
            border-radius: 8px !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            cursor: pointer !important;
            margin-left: auto !important;
            flex-shrink: 0 !important;
            transition: all 0.2s ease !important;
        }
        .bb-drawer-accordion-btn:hover {
            background: rgba(201, 168, 76, 0.25) !important;
            border-color: #E8C96A !important;
            color: #FFFFFF !important;
        }
        .bb-drawer-sub-menu {
            display: none !important;
            flex-direction: column !important;
            gap: 4px !important;
            padding: 4px 0 6px 14px !important;
            margin-left: 10px !important;
            border-left: 2px solid rgba(201, 168, 76, 0.35) !important;
        }
        .bb-drawer-parent-wrap.open .bb-drawer-sub-menu,
        .bb-drawer-sub-menu.open {
            display: flex !important;
        }
        .bb-drawer-sub-link {
            display: flex !important;
            align-items: center !important;
            gap: 10px !important;
            padding: 9px 14px !important;
            border-radius: 8px !important;
            color: #D4C5A9 !important;
            font-family: 'Hind Siliguri', sans-serif !important;
            font-size: 13.5px !important;
            font-weight: 500 !important;
            text-decoration: none !important;
            background: rgba(255, 255, 255, 0.02) !important;
            border: 1px solid rgba(255, 255, 255, 0.04) !important;
            transition: all 0.2s ease !important;
        }
        .bb-drawer-sub-bullet {
            color: #C9A84C !important;
            font-size: 10px !important;
            line-height: 1 !important;
        }
        .bb-drawer-sub-link:hover,
        .bb-drawer-sub-link.active {
            color: #FCE694 !important;
            background: rgba(201, 168, 76, 0.15) !important;
            border-color: rgba(201, 168, 76, 0.4) !important;
            transform: translateX(4px) !important;
        }

        /* ==========================================================================
           LUXURY LIVE AJAX SEARCH AUTOCOMPLETE DROPDOWN & CLEAR BUTTON
           ========================================================================== */
        .bb-search-input {
            font-size: 16px !important;
            padding-right: 72px !important;
        }
        /* Suppress browser native cancel & clear buttons to eliminate duplicate 'X' */
        .bb-search-input::-webkit-search-cancel-button,
        .bb-search-input::-webkit-search-decoration,
        .bb-search-input::-webkit-search-results-button,
        .bb-search-input::-webkit-search-results-decoration {
            -webkit-appearance: none !important;
            appearance: none !important;
            display: none !important;
            width: 0 !important;
            height: 0 !important;
        }
        .bb-search-input::-ms-clear,
        .bb-search-input::-ms-reveal {
            display: none !important;
            width: 0 !important;
            height: 0 !important;
        }
        .bb-search-clear-btn {
            position: absolute !important;
            right: 44px !important;
            top: 50% !important;
            transform: translateY(-50%) !important;
            background: rgba(255, 255, 255, 0.12) !important;
            border: 1px solid rgba(201, 168, 76, 0.35) !important;
            color: #E6DCB8 !important;
            width: 22px !important;
            height: 22px !important;
            border-radius: 50% !important;
            font-size: 11px !important;
            font-weight: 700 !important;
            line-height: 1 !important;
            display: none;
            align-items: center !important;
            justify-content: center !important;
            cursor: pointer !important;
            transition: all 0.18s ease !important;
            z-index: 10 !important;
            padding: 0 !important;
        }
        .bb-search-clear-btn:hover {
            background: rgba(201, 168, 76, 0.25) !important;
            border-color: #E8C96A !important;
            color: #FFFFFF !important;
            transform: translateY(-50%) scale(1.08) !important;
        }
        .bb-search-dropdown {
            display: none !important;
            position: absolute !important;
            top: calc(100% + 8px) !important;
            left: 0 !important;
            right: 0 !important;
            width: 100% !important;
            max-height: 440px !important;
            background: linear-gradient(175deg, #1C1814 0%, #100E0C 100%) !important;
            border: 1.5px solid rgba(201, 168, 76, 0.45) !important;
            border-radius: 14px !important;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.88), 0 0 20px rgba(201, 168, 76, 0.15) !important;
            z-index: 99999 !important;
            overflow: hidden !important;
            flex-direction: column !important;
            backdrop-filter: blur(14px) !important;
            -webkit-backdrop-filter: blur(14px) !important;
        }
        .bb-search-dropdown.is-open {
            display: flex !important;
        }
        .bb-search-dropdown-header {
            display: flex !important;
            align-items: center !important;
            justify-content: space-between !important;
            padding: 8px 12px !important;
            background: rgba(0, 0, 0, 0.5) !important;
            border-bottom: 1px solid rgba(201, 168, 76, 0.25) !important;
            font-family: 'Hind Siliguri', sans-serif !important;
        }
        .bb-search-dropdown-title {
            color: #E8C96A !important;
            font-size: 12.5px !important;
            font-weight: 700 !important;
            display: flex !important;
            align-items: center !important;
            gap: 5px !important;
        }
        .bb-search-dropdown-close-btn {
            background: rgba(255, 255, 255, 0.08) !important;
            border: 1px solid rgba(201, 168, 76, 0.3) !important;
            color: #D4C5A9 !important;
            padding: 3px 9px !important;
            border-radius: 6px !important;
            font-size: 11.5px !important;
            font-weight: 600 !important;
            display: inline-flex !important;
            align-items: center !important;
            gap: 4px !important;
            cursor: pointer !important;
            transition: all 0.18s ease !important;
        }
        .bb-search-dropdown-close-btn:hover {
            background: rgba(201, 168, 76, 0.2) !important;
            border-color: #E8C96A !important;
            color: #FAF5EA !important;
            transform: scale(1.02) !important;
        }
        .bb-search-results-list {
            overflow-y: auto !important;
            max-height: 380px !important;
            padding: 8px !important;
            display: flex !important;
            flex-direction: column !important;
            gap: 6px !important;
            scrollbar-width: thin !important;
            scrollbar-color: rgba(201, 168, 76, 0.35) transparent !important;
        }
        .bb-search-results-list::-webkit-scrollbar {
            width: 4px !important;
        }
        .bb-search-results-list::-webkit-scrollbar-thumb {
            background: rgba(201, 168, 76, 0.35) !important;
            border-radius: 9999px !important;
        }
        .bb-search-item-row {
            display: flex !important;
            align-items: center !important;
            justify-content: space-between !important;
            gap: 12px !important;
            padding: 8px 10px !important;
            border-radius: 10px !important;
            background: rgba(255, 255, 255, 0.02) !important;
            border: 1px solid rgba(255, 255, 255, 0.05) !important;
            transition: all 0.18s ease !important;
        }
        .bb-search-item-row:hover,
        .bb-search-item-row.is-selected {
            background: linear-gradient(90deg, rgba(201, 168, 76, 0.18) 0%, rgba(201, 168, 76, 0.06) 100%) !important;
            border-color: rgba(201, 168, 76, 0.45) !important;
        }
        .bb-search-item-link {
            display: flex !important;
            align-items: center !important;
            gap: 12px !important;
            flex: 1 !important;
            min-width: 0 !important;
            text-decoration: none !important;
        }
        .bb-search-item-thumb {
            width: 42px !important;
            height: 58px !important;
            border-radius: 6px !important;
            object-fit: cover !important;
            background-color: #24201C !important;
            border: 1px solid rgba(201, 168, 76, 0.3) !important;
            flex-shrink: 0 !important;
            box-shadow: 0 2px 6px rgba(0,0,0,0.4) !important;
        }
        .bb-search-item-info {
            flex: 1 !important;
            min-width: 0 !important;
            display: flex !important;
            flex-direction: column !important;
            gap: 2px !important;
        }
        .bb-search-item-title {
            font-family: 'Hind Siliguri', sans-serif !important;
            font-size: 14px !important;
            font-weight: 600 !important;
            line-height: 1.4 !important;
            color: #FAF5EA !important;
            white-space: nowrap !important;
            overflow: hidden !important;
            text-overflow: ellipsis !important;
            transition: color 0.15s ease !important;
        }
        .bb-search-item-row:hover .bb-search-item-title {
            color: #FCE694 !important;
        }
        .bb-search-item-author {
            font-family: 'Hind Siliguri', sans-serif !important;
            font-size: 12px !important;
            font-weight: 400 !important;
            line-height: 1.4 !important;
            color: #C8BBA8 !important;
            white-space: nowrap !important;
            overflow: hidden !important;
            text-overflow: ellipsis !important;
        }
        .bb-search-item-price-wrap {
            display: flex !important;
            align-items: center !important;
            gap: 6px !important;
            font-family: 'Hind Siliguri', sans-serif !important;
            margin-top: 1px !important;
        }
        .bb-search-item-price {
            color: #FCE694 !important;
            font-weight: 800 !important;
            font-size: 13px !important;
        }
        .bb-search-item-compare {
            color: #78716C !important;
            text-decoration: line-through !important;
            font-size: 11.5px !important;
        }
        .bb-search-item-discount {
            background: rgba(201, 168, 76, 0.18) !important;
            border: 1px solid rgba(201, 168, 76, 0.4) !important;
            color: #FCE694 !important;
            font-size: 10px !important;
            font-weight: 700 !important;
            padding: 1.5px 6px !important;
            border-radius: 4px !important;
            line-height: 1.2 !important;
        }
        .bb-search-item-action {
            flex-shrink: 0 !important;
        }
        .bb-search-add-btn {
            background: linear-gradient(135deg, rgba(201, 168, 76, 0.22) 0%, rgba(232, 201, 106, 0.12) 100%) !important;
            border: 1px solid #C9A84C !important;
            color: #FCE694 !important;
            font-family: 'Hind Siliguri', sans-serif !important;
            font-size: 11.5px !important;
            font-weight: 700 !important;
            padding: 5px 9px !important;
            border-radius: 7px !important;
            cursor: pointer !important;
            white-space: nowrap !important;
            display: inline-flex !important;
            align-items: center !important;
            gap: 4px !important;
            transition: all 0.18s ease !important;
        }
        .bb-search-add-btn:hover {
            background: linear-gradient(135deg, #C9A84C 0%, #E8C96A 100%) !important;
            color: #12100E !important;
            border-color: #E8C96A !important;
            transform: scale(1.03) !important;
        }
        .bb-search-stock-out {
            background: #374151 !important;
            color: #9CA3AF !important;
            font-family: 'Hind Siliguri', sans-serif !important;
            font-size: 10.5px !important;
            font-weight: 600 !important;
            padding: 4px 7px !important;
            border-radius: 6px !important;
            white-space: nowrap !important;
        }
        .bb-search-dropdown-footer {
            padding: 10px 14px !important;
            background: rgba(0, 0, 0, 0.45) !important;
            border-top: 1px solid rgba(201, 168, 76, 0.3) !important;
            text-align: center !important;
            font-family: 'Hind Siliguri', sans-serif !important;
        }
        .bb-search-footer-link {
            color: #E8C96A !important;
            text-decoration: none !important;
            font-size: 13px !important;
            font-weight: 700 !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            gap: 6px !important;
            transition: color 0.15s ease !important;
        }
        .bb-search-footer-link:hover {
            color: #FFF !important;
            text-decoration: underline !important;
        }
        .bb-search-loading,
        .bb-search-empty {
            padding: 24px 16px !important;
            text-align: center !important;
            font-family: 'Hind Siliguri', sans-serif !important;
            color: #D4C5A9 !important;
            font-size: 13.5px !important;
            display: flex !important;
            flex-direction: column !important;
            align-items: center !important;
            justify-content: center !important;
            gap: 8px !important;
        }
        .bb-search-spinner {
            width: 22px !important;
            height: 22px !important;
            border: 2.5px solid rgba(201, 168, 76, 0.25) !important;
            border-top-color: #E8C96A !important;
            border-radius: 50% !important;
            animation: bb-search-spin 0.75s linear infinite !important;
        }
        @keyframes bb-search-spin {
            to { transform: rotate(360deg); }
        }
        .bb-search-section-label {
            font-family: 'Hind Siliguri', sans-serif !important;
            font-size: 12px !important;
            font-weight: 600 !important;
            letter-spacing: 0.3px !important;
            color: #E8C96A !important;
            padding: 6px 8px 3px 8px !important;
            display: flex !important;
            align-items: center !important;
            gap: 7px !important;
            border-top: 1px dashed rgba(201, 168, 76, 0.22) !important;
            margin-top: 5px !important;
        }
        .bb-search-section-label:first-child {
            border-top: none !important;
            margin-top: 0 !important;
            padding-top: 2px !important;
        }
        .bb-search-monogram {
            font-family: 'Playfair Display', serif !important;
            font-size: 15px !important;
            font-weight: 700 !important;
            color: #E8C96A !important;
            line-height: 1 !important;
        }
        .bb-search-entity-row {
            display: flex !important;
            align-items: center !important;
            justify-content: space-between !important;
            padding: 7px 10px !important;
            border-radius: 8px !important;
            background: rgba(255, 255, 255, 0.03) !important;
            border: 1px solid rgba(255, 255, 255, 0.06) !important;
            text-decoration: none !important;
            transition: all 0.18s ease !important;
            gap: 10px !important;
        }
        .bb-search-entity-row:hover,
        .bb-search-entity-row.is-selected {
            background: rgba(201, 168, 76, 0.15) !important;
            border-color: rgba(201, 168, 76, 0.45) !important;
        }
        .bb-search-entity-left {
            display: flex !important;
            align-items: center !important;
            gap: 10px !important;
            min-width: 0 !important;
            flex: 1 !important;
        }
        .bb-search-entity-icon {
            width: 32px !important;
            height: 32px !important;
            border-radius: 6px !important;
            background: rgba(201, 168, 76, 0.12) !important;
            border: 1px solid rgba(201, 168, 76, 0.3) !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            color: #E8C96A !important;
            flex-shrink: 0 !important;
            overflow: hidden !important;
        }
        .bb-search-entity-img {
            width: 100% !important;
            height: 100% !important;
            object-fit: cover !important;
        }
        .bb-search-entity-name {
            font-family: 'Hind Siliguri', sans-serif !important;
            font-size: 13px !important;
            font-weight: 700 !important;
            color: #FAF5EA !important;
            white-space: nowrap !important;
            overflow: hidden !important;
            text-overflow: ellipsis !important;
        }
        .bb-search-entity-right {
            display: flex !important;
            align-items: center !important;
            gap: 6px !important;
            flex-shrink: 0 !important;
        }
        .bb-search-entity-badge {
            font-family: 'Hind Siliguri', sans-serif !important;
            font-size: 10.5px !important;
            font-weight: 600 !important;
            color: #E8C96A !important;
            background: rgba(201, 168, 76, 0.12) !important;
            border: 1px solid rgba(201, 168, 76, 0.25) !important;
            padding: 2px 7px !important;
            border-radius: 9999px !important;
            white-space: nowrap !important;
        }
        .bb-search-entity-arrow {
            color: #C9A84C !important;
            transition: transform 0.15s ease !important;
        }
        .bb-search-entity-row:hover .bb-search-entity-arrow {
            transform: translateX(2px) !important;
            color: #FAF5EA !important;
        }
    </style>

    <!-- Desktop Sub-Nav Categories (>= 769px) -->
    <nav class="bb-subnav no-scrollbar">
        <div class="bb-subnav-links">
            @if ($navMenuItems->isNotEmpty())
                @foreach ($navMenuItems as $item)
                    @php
                        $itemUrl = $item->formattedUrl();
                        $isCurrent = $item->isCurrent();
                        $hasChildren = $item->hasChildren();
                        $titleLower = mb_strtolower($item->title ?? '', 'UTF-8');
                        $urlLower = is_object($item) && method_exists($item, 'formattedUrl') ? mb_strtolower((string)$item->formattedUrl(), 'UTF-8') : '';
                        $isOffer = str_contains($titleLower, 'অফার') || str_contains($titleLower, 'offer') || str_contains($urlLower, 'offers');
                        $isPreorder = str_contains($titleLower, 'প্রি-অর্ডার') || str_contains($titleLower, 'প্রি অর্ডার') || str_contains($titleLower, 'preorder') || str_contains($titleLower, 'pre-order') || str_contains($urlLower, 'preorders');
                    @endphp

                    @if ($hasChildren)
                        <div class="bb-subnav-dropdown">
                            <a href="{{ $itemUrl }}" target="{{ $item->target }}" class="bb-subnav-link bb-dropdown-toggle {{ $isCurrent ? 'active' : '' }}">
                                @if ($isOffer)
                                    <span class="bb-offer-icon">{!! $getMenuIcon($item, true, 15) !!}</span>
                                @elseif ($isPreorder)
                                    <span class="bb-preorder-icon">{!! $getMenuIcon($item, false, 14) !!}</span>
                                @endif
                                <span>{{ $item->title }}</span>
                                @if ($item->badge_text)
                                    <span class="bb-nav-badge" style="{{ $item->badge_color ? 'background-color: ' . $item->badge_color . ' !important;' : '' }}">{{ $item->badge_text }}</span>
                                @endif
                                <svg class="bb-dropdown-caret" width="12" height="12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7" />
                                </svg>
                            </a>
                            <div class="bb-dropdown-menu">
                                <div class="bb-dropdown-inner">
                                    @foreach ($item->children as $child)
                                        @php
                                            $childUrl = $child->formattedUrl();
                                            $childCurrent = $child->isCurrent();
                                        @endphp
                                        <a href="{{ $childUrl }}" target="{{ $child->target }}" class="bb-dropdown-item {{ $childCurrent ? 'active' : '' }}">
                                            <span class="bb-dropdown-icon">{!! $getMenuIcon($child, false, 14) !!}</span>
                                            <span class="bb-dropdown-title">{{ $child->title }}</span>
                                            @if ($child->badge_text)
                                                <span class="bb-nav-badge" style="{{ $child->badge_color ? 'background-color: ' . $child->badge_color . ' !important;' : '' }}">{{ $child->badge_text }}</span>
                                            @endif
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @elseif ($isOffer)
                        <a href="{{ $itemUrl }}" target="{{ $item->target }}" class="bb-offer-pill {{ $isCurrent ? 'active' : '' }}">
                            <span class="bb-offer-icon">{!! $getMenuIcon($item, true, 15) !!}</span>
                            <span>{{ $item->title }}</span>
                            @if ($item->badge_text)
                                <span class="bb-nav-badge" style="{{ $item->badge_color ? 'background-color: ' . $item->badge_color . ' !important;' : '' }}">{{ $item->badge_text }}</span>
                            @endif
                        </a>
                    @elseif ($isPreorder)
                        <a href="{{ $itemUrl }}" target="{{ $item->target }}" class="bb-subnav-link {{ $isCurrent ? 'active' : '' }}">
                            <span class="bb-preorder-icon">{!! $getMenuIcon($item, false, 14) !!}</span>
                            <span>{{ $item->title }}</span>
                            @if ($item->badge_text)
                                <span class="bb-nav-badge" style="{{ $item->badge_color ? 'background-color: ' . $item->badge_color . ' !important;' : '' }}">{{ $item->badge_text }}</span>
                            @endif
                        </a>
                    @else
                        <a href="{{ $itemUrl }}" target="{{ $item->target }}" class="bb-subnav-link {{ $isCurrent ? 'active' : '' }}">
                            <span>{{ $item->title }}</span>
                            @if ($item->badge_text)
                                <span class="bb-nav-badge" style="{{ $item->badge_color ? 'background-color: ' . $item->badge_color . ' !important;' : '' }}">{{ $item->badge_text }}</span>
                            @endif
                        </a>
                    @endif
                @endforeach
            @else
                <a href="{{ route('index') }}" class="bb-subnav-link {{ request()->routeIs('index') ? 'active' : '' }}">
                    <span>হোম</span>
                </a>
                <a href="{{ route('categories.index') }}" class="bb-subnav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                    <span>বইয়ের বিষয়</span>
                </a>
                <a href="{{ route('authors.index') }}" class="bb-subnav-link {{ request()->routeIs('authors.*') ? 'active' : '' }}">
                    <span>জনপ্রিয় লেখকগণ</span>
                </a>
                <a href="{{ route('publishers.index') }}" class="bb-subnav-link {{ request()->routeIs('publishers.*') ? 'active' : '' }}">
                    <span>প্রকাশনীসমূহ</span>
                </a>
                <a href="{{ route('offers.index') }}" class="bb-offer-pill">
                    <span class="bb-offer-icon"><svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343A7.975 7.975 0 0120 13a7.975 7.975 0 01-2.343 5.657z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.879 16.121A3 3 0 1012.015 11L11 14H9c0 .768.293 1.536.879 2.121z"/></svg></span>
                    <span>আজকের অফার</span>
                </a>
                <a href="{{ route('preorders.index') }}" class="bb-subnav-link {{ request()->routeIs('preorders.*') ? 'active' : '' }}">
                    <span class="bb-preorder-icon"><svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24"><path d="M13 10V3L4 14h7v7l9-11h-7z"/></svg></span>
                    <span>প্রি-অর্ডার</span>
                </a>
                <a href="{{ route('orders.track') }}" class="bb-subnav-link {{ request()->routeIs('orders.track') ? 'active' : '' }}">
                    <span>অর্ডার ট্র্যাক করুন</span>
                </a>
            @endif
        </div>
    </nav>
</header>

<!-- Mobile Navigation Drawer System -->
<div id="bb-drawer-backdrop" class="bb-drawer-overlay" aria-hidden="true"></div>

<aside id="bb-mobile-drawer" class="bb-mobile-drawer" aria-label="মোবাইল নেভিগেশন মেনু" aria-hidden="true" inert>
    <div class="bb-drawer-header">
        <div style="display: flex; align-items: center; gap: 8px;">
            @if ($logoUrl)
                <img src="{{ image_thumb($logoUrl, 300, 80, 90, 'webp') }}" alt="{{ $siteName }}" width="160" height="40" loading="lazy" decoding="async" style="height: 40px; max-height: 44px; width: auto; max-width: 180px; object-fit: contain; object-position: left center; image-rendering: -webkit-optimize-contrast; display: block;" />
            @else
                <span style="font-family: 'Playfair Display', serif; font-weight: 700; font-size: 18px; color: #FAF5EA;">
                    {{ $siteName }}
                </span>
            @endif
        </div>

        <button type="button" id="bb-drawer-close-btn" class="bb-drawer-close" aria-label="মেনু বন্ধ করুন">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <line x1="18" y1="6" x2="6" y2="18"></line>
                <line x1="6" y1="6" x2="18" y2="18"></line>
            </svg>
        </button>
    </div>

    <div class="bb-drawer-body">
        @if ($navMenuItems->isNotEmpty())
            @foreach ($navMenuItems as $mItem)
                @php
                    $mUrl = $mItem->formattedUrl();
                    $mCurrent = $mItem->isCurrent();
                    $mHasChildren = $mItem->hasChildren();
                    $isOffer = Str::contains(strtolower($mItem->title), ['অফার', 'offer']);
                @endphp

                @if ($mHasChildren)
                    <div class="bb-drawer-parent-wrap">
                        <div class="bb-drawer-item bb-drawer-parent-item {{ $mCurrent ? 'active' : '' }}" style="display: flex; align-items: center; justify-content: space-between; padding: 6px 10px 6px 12px;">
                            <a href="{{ $mUrl }}" target="{{ $mItem->target }}" class="bb-drawer-parent-link" style="display: flex; align-items: center; gap: 12px; flex: 1; text-decoration: none; min-width: 0; color: inherit;">
                                <span class="bb-drawer-icon" @if($isOffer) style="background: rgba(232, 201, 106, 0.2); color: #FCE694;" @endif>
                                    {!! $getMenuIcon($mItem, $isOffer) !!}
                                </span>
                                <span class="bb-drawer-title" @if($isOffer) style="color: #FCE694; font-weight: 700;" @endif>{{ $mItem->title }}</span>
                                @if ($mItem->badge_text)
                                    <span class="bb-nav-badge ml-2" style="{{ $mItem->badge_color ? 'background-color: ' . $mItem->badge_color . ' !important;' : '' }}">{{ $mItem->badge_text }}</span>
                                @endif
                            </a>
                            <button type="button" class="bb-drawer-accordion-btn js-toggle-mobile-sub" aria-label="টগল করুন" title="টগল করুন">
                                <svg class="bb-accordion-arrow" width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="color: #C9A84C;">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                        </div>
                        <div class="bb-drawer-sub-menu">
                            @foreach ($mItem->children as $sub)
                                @php
                                    $subUrl = $sub->formattedUrl();
                                    $subCurrent = $sub->isCurrent();
                                @endphp
                                <a href="{{ $subUrl }}" target="{{ $sub->target }}" class="bb-drawer-sub-link {{ $subCurrent ? 'active' : '' }}">
                                    <span class="bb-drawer-sub-bullet">✦</span>
                                    <span>{{ $sub->title }}</span>
                                    @if ($sub->badge_text)
                                        <span class="bb-nav-badge ml-auto" style="{{ $sub->badge_color ? 'background-color: ' . $sub->badge_color . ' !important;' : '' }}">{{ $sub->badge_text }}</span>
                                    @endif
                                </a>
                            @endforeach
                        </div>
                    </div>
                @else
                    <a href="{{ $mUrl }}" target="{{ $mItem->target }}" class="bb-drawer-item {{ $mCurrent ? 'active' : '' }}">
                        <span class="bb-drawer-icon" @if($isOffer) style="background: rgba(232, 201, 106, 0.2); color: #FCE694;" @endif>
                            {!! $getMenuIcon($mItem, $isOffer) !!}
                        </span>
                        <span @if($isOffer) style="color: #FCE694; font-weight: 700;" @endif>{{ $mItem->title }}</span>
                        @if ($mItem->badge_text)
                            <span class="bb-nav-badge ml-auto" style="{{ $mItem->badge_color ? 'background-color: ' . $mItem->badge_color . ' !important;' : '' }}">{{ $mItem->badge_text }}</span>
                        @endif
                    </a>
                @endif
            @endforeach

            <a href="{{ $wishlistUrl }}" class="bb-drawer-item {{ request()->routeIs('customer.wishlist.*') ? 'active' : '' }}">
                <span class="bb-drawer-icon" style="color: #E8C96A;">
                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                    </svg>
                </span>
                <span>পছন্দ তালিকা (উইশলিস্ট)</span>
                <span class="bb-nav-badge ml-auto js-wishlist-count" style="{{ $headerWishlistCount > 0 ? '' : 'display: none;' }}">{{ $headerWishlistCount }}</span>
            </a>

            @if (auth('customer')->check())
                @php
                    $drawerCust = auth('customer')->user();
                @endphp
                <div class="bb-drawer-user-card">
                    <div class="bb-drawer-user-header">
                        <div class="bb-drawer-user-avatar">{{ strtoupper(mb_substr($drawerCust->name, 0, 1)) }}</div>
                        <div class="bb-drawer-user-meta">
                            <div class="bb-drawer-user-name">{{ $drawerCust->name }}</div>
                            <div class="bb-drawer-user-contact">{{ $drawerCust->email ?: $drawerCust->phone }}</div>
                        </div>
                    </div>
                    <div class="bb-drawer-user-links">
                        <a href="{{ route('customer.dashboard') }}" class="bb-drawer-user-sublink">
                            <span class="bb-drawer-user-sublink-icon">
                                <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                                </svg>
                            </span>
                            <span>Dashboard</span>
                        </a>
                        <a href="{{ route('customer.orders.index') }}" class="bb-drawer-user-sublink">
                            <span class="bb-drawer-user-sublink-icon">
                                <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                </svg>
                            </span>
                            <span>My Orders</span>
                        </a>
                        <a href="{{ route('customer.wishlist.index') }}" class="bb-drawer-user-sublink">
                            <span class="bb-drawer-user-sublink-icon">
                                <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                </svg>
                            </span>
                            <span>My Wishlist</span>
                        </a>
                        <a href="{{ route('customer.account.profile.edit') }}" class="bb-drawer-user-sublink">
                            <span class="bb-drawer-user-sublink-icon">
                                <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </span>
                            <span>Profile Settings</span>
                        </a>
                        <form method="POST" action="{{ route('customer.logout') }}" style="margin: 0; width: 100%;">
                            @csrf
                            <button type="submit" class="bb-drawer-logout-btn" title="Log Out">
                                <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                                </svg>
                                <span>Log Out</span>
                            </button>
                        </form>
                    </div>
                </div>
            @else
                <a href="{{ route('customer.login') }}" class="bb-drawer-item">
                    <span class="bb-drawer-icon">
                        <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </span>
                    <span>লগইন / সাইন আপ</span>
                </a>
            @endif
        @else
            <a href="{{ route('index') }}" class="bb-drawer-item {{ request()->routeIs('index') ? 'active' : '' }}">
                <span class="bb-drawer-icon">
                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                </span>
                <span>হোম</span>
            </a>

            <a href="{{ route('categories.index') }}" class="bb-drawer-item {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                <span class="bb-drawer-icon">
                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                </span>
                <span>সকল বইয়ের বিষয় ও ক্যাটাগরি</span>
            </a>

            <a href="{{ route('authors.index') }}" class="bb-drawer-item {{ request()->routeIs('authors.*') ? 'active' : '' }}">
                <span class="bb-drawer-icon">
                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                    </svg>
                </span>
                <span>জনপ্রিয় লেখকগণ</span>
            </a>

            <a href="{{ route('publishers.index') }}" class="bb-drawer-item {{ request()->routeIs('publishers.*') ? 'active' : '' }}">
                <span class="bb-drawer-icon">
                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                </span>
                <span>প্রকাশনীসমূহ</span>
            </a>

            <a href="{{ route('offers.index') }}" class="bb-drawer-item {{ request()->routeIs('offers.*') ? 'active' : '' }}">
                <span class="bb-drawer-icon" style="background: rgba(232, 201, 106, 0.2); color: #FCE694;">
                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343A7.975 7.975 0 0120 13a7.975 7.975 0 01-2.343 5.657z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.879 16.121A3 3 0 1012.015 11L11 14H9c0 .768.293 1.536.879 2.121z"/>
                    </svg>
                </span>
                <span style="color: #FCE694; font-weight: 700;">আজকের বিশেষ অফার</span>
            </a>

            <a href="{{ route('preorders.index') }}" class="bb-drawer-item {{ request()->routeIs('preorders.*') ? 'active' : '' }}">
                <span class="bb-drawer-icon">
                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                </span>
                <span>প্রি-অর্ডার বইসমূহ</span>
            </a>

            <a href="{{ route('orders.track') }}" class="bb-drawer-item {{ request()->routeIs('orders.track') ? 'active' : '' }}">
                <span class="bb-drawer-icon">
                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"/>
                    </svg>
                </span>
                <span>অর্ডার ট্র্যাকিং</span>
            </a>

            <a href="{{ $wishlistUrl }}" class="bb-drawer-item {{ request()->routeIs('customer.wishlist.*') ? 'active' : '' }}">
                <span class="bb-drawer-icon" style="color: #E8C96A;">
                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                    </svg>
                </span>
                <span>পছন্দ তালিকা (উইশলিস্ট)</span>
                <span class="bb-nav-badge ml-auto js-wishlist-count" style="{{ $headerWishlistCount > 0 ? '' : 'display: none;' }}">{{ $headerWishlistCount }}</span>
            </a>

            @if (auth('customer')->check())
                @php
                    $drawerCustFallback = auth('customer')->user();
                @endphp
                <div class="bb-drawer-user-card">
                    <div class="bb-drawer-user-header">
                        <div class="bb-drawer-user-avatar">{{ strtoupper(mb_substr($drawerCustFallback->name, 0, 1)) }}</div>
                        <div class="bb-drawer-user-meta">
                            <div class="bb-drawer-user-name">{{ $drawerCustFallback->name }}</div>
                            <div class="bb-drawer-user-contact">{{ $drawerCustFallback->email ?: $drawerCustFallback->phone }}</div>
                        </div>
                    </div>
                    <div class="bb-drawer-user-links">
                        <a href="{{ route('customer.dashboard') }}" class="bb-drawer-user-sublink">
                            <span class="bb-drawer-user-sublink-icon">
                                <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                                </svg>
                            </span>
                            <span>Dashboard</span>
                        </a>
                        <a href="{{ route('customer.orders.index') }}" class="bb-drawer-user-sublink">
                            <span class="bb-drawer-user-sublink-icon">
                                <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                </svg>
                            </span>
                            <span>My Orders</span>
                        </a>
                        <a href="{{ route('customer.wishlist.index') }}" class="bb-drawer-user-sublink">
                            <span class="bb-drawer-user-sublink-icon">
                                <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                </svg>
                            </span>
                            <span>My Wishlist</span>
                        </a>
                        <a href="{{ route('customer.account.profile.edit') }}" class="bb-drawer-user-sublink">
                            <span class="bb-drawer-user-sublink-icon">
                                <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </span>
                            <span>Profile Settings</span>
                        </a>
                        <form method="POST" action="{{ route('customer.logout') }}" style="margin: 0; width: 100%;">
                            @csrf
                            <button type="submit" class="bb-drawer-logout-btn" title="Log Out">
                                <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                                </svg>
                                <span>Log Out</span>
                            </button>
                        </form>
                    </div>
                </div>
            @else
                <a href="{{ route('customer.login') }}" class="bb-drawer-item">
                    <span class="bb-drawer-icon">
                        <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </span>
                    <span>লগইন / সাইন আপ</span>
                </a>
            @endif
        @endif
    </div>

    <div class="bb-drawer-footer">
        @if ($supportPhone)
            <a href="tel:{{ preg_replace('/[^0-9+]/', '', $supportPhone) }}" class="bb-drawer-hotline-btn">
                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                </svg>
                <span>হটলাইন: {{ $supportPhone }}</span>
            </a>
        @endif
        <div class="bb-drawer-trust-badge">
            <svg width="18" height="18" style="color: #E8C96A; flex-shrink: 0;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
            </svg>
            <span>১০০% অথেনটিক অরিজিনাল বই ও ক্যাশ অন ডেলিভারি</span>
        </div>
    </div>
</aside>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const openBtn = document.getElementById('bb-drawer-open-btn');
        const closeBtn = document.getElementById('bb-drawer-close-btn');
        const drawer = document.getElementById('bb-mobile-drawer');
        const backdrop = document.getElementById('bb-drawer-backdrop');

        function openDrawer() {
            if (drawer && backdrop) {
                drawer.classList.add('active');
                backdrop.classList.add('active');
                drawer.removeAttribute('inert');
                drawer.setAttribute('aria-hidden', 'false');
                document.body.style.overflow = 'hidden';
            }
        }

        function closeDrawer() {
            if (drawer && backdrop) {
                drawer.classList.remove('active');
                backdrop.classList.remove('active');
                drawer.setAttribute('inert', '');
                drawer.setAttribute('aria-hidden', 'true');
                document.body.style.overflow = '';
            }
        }

        if (openBtn) openBtn.addEventListener('click', openDrawer);
        if (closeBtn) closeBtn.addEventListener('click', closeDrawer);
        if (backdrop) backdrop.addEventListener('click', closeDrawer);

        // Mobile drawer accordion submenu toggle
        document.querySelectorAll('.js-toggle-mobile-sub').forEach(function (btn) {
            btn.addEventListener('click', function (e) {
                e.preventDefault();
                e.stopPropagation();
                const wrap = this.closest('.bb-drawer-parent-wrap');
                if (!wrap) return;
                wrap.classList.toggle('open');
            });
        });

        // Desktop dropdown hover & click behavior
        document.querySelectorAll('.bb-subnav-dropdown').forEach(function (dropdown) {
            let timeout;
            dropdown.addEventListener('mouseenter', function () {
                clearTimeout(timeout);
                dropdown.classList.add('is-open');
            });
            dropdown.addEventListener('mouseleave', function () {
                timeout = setTimeout(function () {
                    dropdown.classList.remove('is-open');
                }, 150);
            });
            const toggle = dropdown.querySelector('.bb-dropdown-toggle');
            if (toggle) {
                toggle.addEventListener('click', function (e) {
                    if (window.innerWidth >= 769 && (toggle.getAttribute('href') === '#' || toggle.getAttribute('href') === '')) {
                        e.preventDefault();
                        dropdown.classList.toggle('is-open');
                    }
                });
            }
        });

        // Customer Header Account Dropdown toggle (desktop/tablet click & outside click)
        document.querySelectorAll('.bb-user-dropdown-wrap').forEach(function (wrap) {
            const btn = wrap.querySelector('.bb-user-dropdown-btn');
            if (btn) {
                btn.addEventListener('click', function (e) {
                    e.preventDefault();
                    e.stopPropagation();
                    const isOpen = wrap.classList.contains('is-open');
                    document.querySelectorAll('.bb-user-dropdown-wrap.is-open').forEach(function (w) {
                        w.classList.remove('is-open');
                    });
                    if (!isOpen) {
                        wrap.classList.add('is-open');
                    }
                });
            }
        });

        document.addEventListener('click', function (e) {
            if (!e.target.closest('.bb-user-dropdown-wrap')) {
                document.querySelectorAll('.bb-user-dropdown-wrap.is-open').forEach(function (wrap) {
                    wrap.classList.remove('is-open');
                });
            }
        });

        // WafiLife-Style Real-Time Live AJAX Search Controller (Desktop & Mobile)
        (function () {
            const searchForms = document.querySelectorAll('.bb-search-box, .bb-search-mobile-wrapper form');

            searchForms.forEach(function (form) {
                const input = form.querySelector('.bb-search-input');
                const clearBtn = form.querySelector('.bb-search-clear-btn');
                const dropdown = form.querySelector('.bb-search-dropdown');
                if (!input || !dropdown) return;

                let debounceTimer = null;
                let abortCtrl = null;
                let activeIndex = -1;
                let cachedData = null;
                let lastQuery = '';

                function escapeHtml(str) {
                    if (!str) return '';
                    return String(str)
                        .replace(/&/g, '&amp;')
                        .replace(/</g, '&lt;')
                        .replace(/>/g, '&gt;')
                        .replace(/"/g, '&quot;')
                        .replace(/'/g, '&#039;');
                }

                function toBnNum(num) {
                    if (num === null || num === undefined) return '';
                    const bnDigits = ['০', '১', '২', '৩', '৪', '৫', '৬', '৭', '৮', '৯'];
                    return String(num).replace(/[0-9]/g, function (d) { return bnDigits[d]; });
                }

                function showDropdown() {
                    dropdown.classList.add('is-open');
                }

                function hideDropdown() {
                    dropdown.classList.remove('is-open');
                    activeIndex = -1;
                }

                function isDropdownOpen() {
                    return dropdown.classList.contains('is-open');
                }

                function updateClearBtn() {
                    if (clearBtn) {
                        clearBtn.style.display = input.value.trim().length > 0 ? 'flex' : 'none';
                    }
                }

                if (clearBtn) {
                    clearBtn.addEventListener('click', function (e) {
                        e.preventDefault();
                        e.stopPropagation();
                        input.value = '';
                        updateClearBtn();
                        hideDropdown();
                        lastQuery = '';
                        cachedData = null;
                        if (abortCtrl) abortCtrl.abort();
                        input.focus();
                    });
                }

                function attachHeaderClose() {
                    dropdown.querySelectorAll('.js-close-search-dropdown').forEach(function (btn) {
                        btn.addEventListener('click', function (e) {
                            e.preventDefault();
                            e.stopPropagation();
                            hideDropdown();
                        });
                    });
                }

                function renderLoading(query) {
                    dropdown.innerHTML = `
                        <div class="bb-search-dropdown-header">
                            <span class="bb-search-dropdown-title">
                                <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                                <span>অনুসন্ধান করা হচ্ছে...</span>
                            </span>
                            <button type="button" class="bb-search-dropdown-close-btn js-close-search-dropdown" aria-label="বন্ধ করুন" title="বন্ধ করুন">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                                <span>বন্ধ</span>
                            </button>
                        </div>
                        <div class="bb-search-loading">
                            <div class="bb-search-spinner"></div>
                            <span>"${escapeHtml(query)}" অনুসন্ধান করা হচ্ছে...</span>
                        </div>
                    `;
                    attachHeaderClose();
                    showDropdown();
                }

                function renderEmpty(query) {
                    dropdown.innerHTML = `
                        <div class="bb-search-dropdown-header">
                            <span class="bb-search-dropdown-title">
                                <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                                <span>কোনো ফলাফল পাওয়া যায়নি</span>
                            </span>
                            <button type="button" class="bb-search-dropdown-close-btn js-close-search-dropdown" aria-label="বন্ধ করুন" title="বন্ধ করুন">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                                <span>বন্ধ</span>
                            </button>
                        </div>
                        <div class="bb-search-empty">
                            <div style="width: 44px; height: 44px; border-radius: 50%; background: rgba(201, 168, 76, 0.12); display: flex; align-items: center; justify-content: center; color: #E8C96A;">
                                <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                </svg>
                            </div>
                            <span style="font-weight: 700; color: #FAF5EA;">"${escapeHtml(query)}" নামে কোনো বই, লেখক বা প্রকাশনী পাওয়া যায়নি!</span>
                            <span style="font-size: 12px; color: #A89882;">বইয়ের নাম, লেখক অথবা প্রকাশনীর সঠিক বানান দিয়ে পুনরায় চেষ্টা করুন।</span>
                        </div>
                    `;
                    attachHeaderClose();
                    showDropdown();
                }

                function renderResults(payload) {
                    const books = payload.data || [];
                    const publishers = payload.publishers || [];
                    const authors = payload.authors || [];
                    const totalCount = payload.total_count || 0;
                    const query = payload.query || '';
                    const viewAllUrl = payload.view_all_url || `{{ route('search') }}?q=${encodeURIComponent(query)}`;

                    if (books.length === 0 && publishers.length === 0 && authors.length === 0) {
                        renderEmpty(query);
                        return;
                    }

                    let sectionsHtml = '';

                    // 1. Publishers Section (if any match)
                    if (publishers.length > 0) {
                        sectionsHtml += `
                            <div class="bb-search-section-label">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
                                    <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>
                                    <line x1="12" y1="6" x2="12" y2="10"/>
                                    <line x1="10" y1="8" x2="14" y2="8"/>
                                </svg>
                                <span>প্রকাশনী (${toBnNum(publishers.length)}টি)</span>
                            </div>
                        `;
                        publishers.forEach(function (pub) {
                            const firstLetter = pub.name ? pub.name.trim().charAt(0).toUpperCase() : 'P';
                            const iconHtml = pub.photo_url
                                ? `<img src="${escapeHtml(pub.photo_url)}" alt="${escapeHtml(pub.name)}" class="bb-search-entity-img" onerror="this.outerHTML='<span class=\\'bb-search-monogram\\'>${escapeHtml(firstLetter)}</span>';">`
                                : `<span class="bb-search-monogram">${escapeHtml(firstLetter)}</span>`;

                            sectionsHtml += `
                                <a href="${escapeHtml(pub.url)}" class="bb-search-entity-row js-search-navigate" title="${escapeHtml(pub.name)} প্রকাশনীর বই দেখুন">
                                    <div class="bb-search-entity-left">
                                        <div class="bb-search-entity-icon">
                                            ${iconHtml}
                                        </div>
                                        <div class="bb-search-entity-name">${escapeHtml(pub.name)}</div>
                                    </div>
                                    <div class="bb-search-entity-right">
                                        ${pub.products_count > 0 ? `<span class="bb-search-entity-badge">${toBnNum(pub.products_count)}টি বই</span>` : ''}
                                        <svg class="bb-search-entity-arrow" width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M9 5l7 7-7 7"/>
                                        </svg>
                                    </div>
                                </a>
                            `;
                        });
                    }

                    // 2. Authors Section (if any match)
                    if (authors.length > 0) {
                        sectionsHtml += `
                            <div class="bb-search-section-label">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M12 19l7-7 3 3-7 7-3-3z"/>
                                    <path d="M18 13l-1.5-7.5L2 2l3.5 14.5L13 18l5-5z"/>
                                    <path d="M2 2l7.586 7.586"/>
                                    <circle cx="11" cy="11" r="2"/>
                                </svg>
                                <span>লেখক (${toBnNum(authors.length)} জন)</span>
                            </div>
                        `;
                        authors.forEach(function (auth) {
                            const iconHtml = auth.photo_url
                                ? `<img src="${escapeHtml(auth.photo_url)}" alt="${escapeHtml(auth.name)}" class="bb-search-entity-img" style="border-radius: 9999px;" onerror="this.outerHTML='<svg width=\\'18\\' height=\\'18\\' fill=\\'none\\' stroke=\\'currentColor\\' viewBox=\\'0 0 24 24\\' stroke-width=\\'1.8\\' stroke-linecap=\\'round\\' stroke-linejoin=\\'round\\'><path d=\\'M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2\\'/><circle cx=\\'12\\' cy=\\'7\\' r=\\'4\\'/></svg>';">`
                                : `<svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>`;

                            sectionsHtml += `
                                <a href="${escapeHtml(auth.url)}" class="bb-search-entity-row js-search-navigate" title="${escapeHtml(auth.name)} এর বই দেখুন">
                                    <div class="bb-search-entity-left">
                                        <div class="bb-search-entity-icon" style="border-radius: 9999px;">
                                            ${iconHtml}
                                        </div>
                                        <div class="bb-search-entity-name">${escapeHtml(auth.name)}</div>
                                    </div>
                                    <div class="bb-search-entity-right">
                                        ${auth.products_count > 0 ? `<span class="bb-search-entity-badge">${toBnNum(auth.products_count)}টি বই</span>` : ''}
                                        <svg class="bb-search-entity-arrow" width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M9 5l7 7-7 7"/>
                                        </svg>
                                    </div>
                                </a>
                            `;
                        });
                    }

                    // 3. Books Section (if any match)
                    if (books.length > 0) {
                        sectionsHtml += `
                            <div class="bb-search-section-label">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
                                    <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>
                                </svg>
                                <span>বইসমূহ (${toBnNum(books.length)}টি)</span>
                            </div>
                        `;

                        books.forEach(function (book, idx) {
                            const discountBadge = book.discount_percent > 0 
                                ? `<span class="bb-search-item-discount">${toBnNum(book.discount_percent)}% ছাড়</span>` 
                                : '';
                            const comparePriceHtml = book.compare_price_formatted 
                                ? `<span class="bb-search-item-compare">${escapeHtml(book.compare_price_formatted)}</span>` 
                                : '';
                            
                            let actionHtml = '';
                            if (book.is_in_stock || book.is_preorder) {
                                actionHtml = `
                                    <button type="button" class="bb-search-add-btn js-search-add-to-bag" data-product-id="${book.id}" title="${book.is_preorder ? 'প্রি-অর্ডার করুন' : 'ব্যাগে যোগ করুন'}">
                                        <svg width="13" height="13" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                                        </svg>
                                        <span>${book.is_preorder ? 'প্রি-অর্ডার' : 'ব্যাগে নিন'}</span>
                                    </button>
                                `;
                            } else {
                                actionHtml = `<span class="bb-search-stock-out">স্টক শেষ</span>`;
                            }

                            sectionsHtml += `
                                <div class="bb-search-item-row" data-index="${idx}" data-url="${escapeHtml(book.url)}">
                                    <a href="${escapeHtml(book.url)}" class="bb-search-item-link js-search-navigate">
                                        <img src="${escapeHtml(book.image_url)}" alt="${escapeHtml(book.name)}" class="bb-search-item-thumb" onerror="this.onerror=null;this.src='{{ asset('images/fallback-book.webp') }}';" loading="lazy">
                                        <div class="bb-search-item-info">
                                            <div class="bb-search-item-title" title="${escapeHtml(book.name)}">${escapeHtml(book.name)}</div>
                                            ${book.author ? `<div class="bb-search-item-author">${escapeHtml(book.author)}</div>` : ''}
                                            <div class="bb-search-item-price-wrap">
                                                <span class="bb-search-item-price">${escapeHtml(book.price_formatted)}</span>
                                                ${comparePriceHtml}
                                                ${discountBadge}
                                            </div>
                                        </div>
                                    </a>
                                    <div class="bb-search-item-action">
                                        ${actionHtml}
                                    </div>
                                </div>
                            `;
                        });
                    }

                    dropdown.innerHTML = `
                        <div class="bb-search-dropdown-header">
                            <span class="bb-search-dropdown-title">
                                <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                                <span>সার্চ ফলাফল</span>
                            </span>
                            <button type="button" class="bb-search-dropdown-close-btn js-close-search-dropdown" aria-label="বন্ধ করুন" title="বন্ধ করুন">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                                <span>বন্ধ</span>
                            </button>
                        </div>
                        <div class="bb-search-results-list">
                            ${sectionsHtml}
                        </div>
                        <div class="bb-search-dropdown-footer">
                            <a href="${escapeHtml(viewAllUrl)}" class="bb-search-footer-link js-search-navigate">
                                <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                                <span><strong>"${escapeHtml(query)}"</strong> দিয়ে সকল বই ও পণ্য দেখুন (${toBnNum(totalCount)}টি বই)</span>
                                <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                                </svg>
                            </a>
                        </div>
                    `;

                    attachHeaderClose();

                    // Close dropdown when navigating to item details
                    dropdown.querySelectorAll('.js-search-navigate').forEach(function (link) {
                        link.addEventListener('click', function () {
                            hideDropdown();
                        });
                    });

                    // Attach add to bag handlers - adds item AND hides search dropdown immediately
                    dropdown.querySelectorAll('.js-search-add-to-bag').forEach(function (btn) {
                        btn.addEventListener('click', function (e) {
                            e.preventDefault();
                            e.stopPropagation();
                            const prodId = this.dataset.productId;
                            hideDropdown(); // Dismiss dropdown immediately!
                            if (window.addToCart) {
                                window.addToCart(prodId, 1);
                            } else if (window.BookishCartDrawer) {
                                window.BookishCartDrawer.add(prodId, 1);
                            }
                        });
                    });

                    showDropdown();
                }

                async function performSearch(query) {
                    if (abortCtrl) {
                        abortCtrl.abort();
                    }
                    abortCtrl = new AbortController();

                    renderLoading(query);

                    try {
                        const response = await fetch(`{{ route('search') }}?q=${encodeURIComponent(query)}&format=json`, {
                            headers: {
                                'Accept': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest'
                            },
                            signal: abortCtrl.signal
                        });

                        if (!response.ok) throw new Error('Search failed');
                        const data = await response.json();
                        cachedData = data;
                        renderResults(data);
                    } catch (err) {
                        if (err.name !== 'AbortError') {
                            renderEmpty(query);
                        }
                    }
                }

                input.addEventListener('input', function () {
                    const query = input.value.trim();
                    updateClearBtn();
                    clearTimeout(debounceTimer);

                    if (query.length < 2) {
                        hideDropdown();
                        lastQuery = '';
                        cachedData = null;
                        return;
                    }

                    if (query === lastQuery && cachedData) {
                        renderResults(cachedData);
                        return;
                    }

                    lastQuery = query;
                    debounceTimer = setTimeout(function () {
                        performSearch(query);
                    }, 250);
                });

                // Native search clear button event
                input.addEventListener('search', function () {
                    if (input.value.trim() === '') {
                        updateClearBtn();
                        hideDropdown();
                        lastQuery = '';
                        cachedData = null;
                    }
                });

                input.addEventListener('focus', function () {
                    const query = input.value.trim();
                    updateClearBtn();
                    if (query.length >= 2) {
                        if (cachedData && query === lastQuery) {
                            renderResults(cachedData);
                        } else {
                            performSearch(query);
                        }
                    }
                });

                // Keyboard Navigation (Arrow Up, Down, Enter, Escape)
                input.addEventListener('keydown', function (e) {
                    if (e.key === 'Escape') {
                        hideDropdown();
                        return;
                    }

                    if (!isDropdownOpen()) return;
                    const items = dropdown.querySelectorAll('.bb-search-item-row');

                    if (e.key === 'ArrowDown') {
                        e.preventDefault();
                        if (items.length > 0) {
                            activeIndex = (activeIndex + 1) % items.length;
                            highlightItem(items);
                        }
                    } else if (e.key === 'ArrowUp') {
                        e.preventDefault();
                        if (items.length > 0) {
                            activeIndex = (activeIndex - 1 + items.length) % items.length;
                            highlightItem(items);
                        }
                    } else if (e.key === 'Enter') {
                        if (activeIndex >= 0 && items[activeIndex]) {
                            e.preventDefault();
                            const link = items[activeIndex].querySelector('.bb-search-item-link');
                            if (link) {
                                hideDropdown();
                                window.location.href = link.getAttribute('href');
                            }
                        }
                    }
                });

                function highlightItem(items) {
                    items.forEach(function (it, idx) {
                        if (idx === activeIndex) {
                            it.classList.add('is-selected');
                            it.scrollIntoView({ block: 'nearest', behavior: 'smooth' });
                        } else {
                            it.classList.remove('is-selected');
                        }
                    });
                }

                // Global outside click & touch listener (capturing phase for 100% reliability)
                const handleGlobalClose = function (e) {
                    if (isDropdownOpen() && !form.contains(e.target)) {
                        hideDropdown();
                    }
                };
                document.addEventListener('pointerdown', handleGlobalClose, true);
                document.addEventListener('touchstart', handleGlobalClose, { passive: true });

                // Dismiss dropdown on window scroll
                let lastScrollTop = window.pageYOffset || document.documentElement.scrollTop;
                window.addEventListener('scroll', function () {
                    const currentScroll = window.pageYOffset || document.documentElement.scrollTop;
                    if (isDropdownOpen() && Math.abs(currentScroll - lastScrollTop) > 30) {
                        hideDropdown();
                    }
                    lastScrollTop = currentScroll;
                }, { passive: true });

                // Initialize clear button on page load if query is preset
                updateClearBtn();
            });
        })();
    });
</script>



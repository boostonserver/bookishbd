@if (filled($samplePdfUrl))
    {{-- Rokomari-Style Look Inside (একটু পড়ে দেখুন) Reader Modal --}}
    <div id="bbLookInsideModal" class="bb-look-inside-modal" aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="lookInsideBookTitle">
        <div class="bb-look-inside-backdrop" id="bbLookInsideBackdrop"></div>

        <div class="bb-look-inside-container">
            {{-- LEFT PANE: Canvas Reader with Toolbar --}}
            <div class="bb-look-inside-reader-pane">
                {{-- Top Control Toolbar --}}
                <div class="bb-reader-topbar">
                    <div class="bb-reader-title-tag">
                        <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                        <span>একটু পড়ে দেখুন</span>
                    </div>

                    <div class="bb-reader-page-counter">
                        <span>পৃষ্ঠা</span>
                        <strong id="bbPdfCurrentPage">1</strong>
                        <span>/</span>
                        <strong id="bbPdfTotalPages">--</strong>
                    </div>

                    <div class="bb-reader-zoom-group">
                        <button type="button" class="bb-reader-btn" id="bbPdfZoomOut" title="ছোট করুন">−</button>
                        <span id="bbPdfZoomDisplay" class="bb-reader-zoom-val">100%</span>
                        <button type="button" class="bb-reader-btn" id="bbPdfZoomIn" title="বড় করুন">+</button>
                        <button type="button" class="bb-reader-btn fit" id="bbPdfZoomFit" title="স্ক্রিনের মাপে ফিট করুন">ফিট</button>
                    </div>

                    <div class="bb-reader-secure-badge" title="গ্রন্থবাজার সিকিউর রিডার">
                        <svg width="13" height="13" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/>
                        </svg>
                        <span>সুরক্ষিত ভিউয়ার</span>
                    </div>

                    {{-- Mobile Close Button --}}
                    <button type="button" class="bb-reader-mobile-close" id="bbBtnCloseMobile" aria-label="বন্ধ করুন">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="18" y1="6" x2="6" y2="18"></line>
                            <line x1="6" y1="6" x2="18" y2="18"></line>
                        </svg>
                    </button>
                </div>

                {{-- Scrollable Canvas Pages Viewport --}}
                <div class="bb-reader-scroll-canvas" id="bbReaderScrollCanvas" oncontextmenu="return false;" ondragstart="return false;">
                    <div id="bbReaderLoadingState" class="bb-reader-loading">
                        <div class="bb-reader-spin-ring"></div>
                        <p>বইয়ের পাতাগুলো লোড হচ্ছে, অনুগ্রহ করে অপেক্ষা করুন...</p>
                    </div>

                    <div id="bbPdfPagesContainer" class="bb-pdf-pages-container"></div>
                </div>
            </div>

            {{-- RIGHT PANE: Floating Book Summary & Go To Cart Card (Exactly like Rokomari Image 2) --}}
            <div class="bb-look-inside-sidebar-pane">
                {{-- Desktop Close Button --}}
                <div class="bb-reader-sidebar-close-row">
                    <button type="button" class="bb-reader-desktop-close" id="bbBtnCloseDesktop" aria-label="বন্ধ করুন">
                        <span class="bb-close-cross flex items-center justify-center">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="18" y1="6" x2="6" y2="18"></line>
                                <line x1="6" y1="6" x2="18" y2="18"></line>
                            </svg>
                        </span>
                        <span class="bb-close-text">বন্ধ করুন</span>
                    </button>
                </div>

                {{-- Book Action Card --}}
                <div class="bb-reader-card-body">
                    <div class="bb-reader-thumb-box">
                        <img src="{{ $primaryImageUrl }}" alt="{{ $product->name }}" class="bb-reader-thumb-img"
                            onerror="this.onerror=null;this.src='{{ asset('images/fallback-book.webp') }}';">
                    </div>

                    <div class="bb-reader-info-box">
                        <h2 class="bb-reader-book-title" id="lookInsideBookTitle">
                            {{ $product->name }}
                        </h2>

                        @php
                            $authorDisplayName = $product->authors->pluck('name')->join(', ') ?: ($primaryAuthor->name ?? $author);
                        @endphp
                        @if ($authorDisplayName)
                            <p class="bb-reader-book-author">
                                <span>লেখক:</span> <strong>{{ $authorDisplayName }}</strong>
                            </p>
                        @endif

                        @if ($product->publisher)
                            <p class="bb-reader-book-publisher">
                                <span>প্রকাশনী:</span> {{ $product->publisher->name }}
                            </p>
                        @endif

                        {{-- Pricing Breakdown --}}
                        <div class="bb-reader-price-strip">
                            @if ($hasDiscount)
                                <span class="bb-reader-old-strike">
                                    ৳{{ number_format((float) $product->compare_at_price, 0) }}
                                </span>
                            @endif

                            <span class="bb-reader-current-price">
                                মোট: ৳{{ number_format((float) $product->price, 0) }}
                            </span>

                            @if ($hasDiscount)
                                <span class="bb-reader-savings-badge">
                                    সাশ্রয়: ৳{{ number_format((float) $product->compare_at_price - (float) $product->price, 0) }}
                                </span>
                            @endif
                        </div>

                        {{-- Action Buttons --}}
                        <div class="bb-reader-actions">
                            <button type="button" class="bb-reader-cart-button" id="bbReaderModalAddToCartBtn">
                                <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                                </svg>
                                <span id="bbReaderCartBtnLabel">ব্যাগে যোগ করুন</span>
                            </button>

                            <button type="button" class="bb-reader-buy-button" id="bbReaderModalBuyNowBtn">
                                <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                </svg>
                                <span>{{ $isPreOrder ? 'এখনই প্রি-অর্ডার করুন' : 'সরাসরি অর্ডার করুন' }}</span>
                            </button>
                        </div>

                        {{-- Service Highlights --}}
                        <div class="bb-reader-perks">
                            <div class="bb-reader-perk-item">
                                <span class="bb-perk-icon flex items-center justify-center">
                                    <svg class="h-3.5 w-3.5 text-current inline-block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                                </span>
                                <span>১০০% আসল ও নতুন বই</span>
                            </div>
                            <div class="bb-reader-perk-item">
                                <span class="bb-perk-icon flex items-center justify-center">
                                    <svg class="h-3.5 w-3.5 text-current inline-block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>
                                </span>
                                <span>সারা দেশে ক্যাশ অন ডেলিভারি</span>
                            </div>
                            <div class="bb-reader-perk-item">
                                <span class="bb-perk-icon flex items-center justify-center">
                                    <svg class="h-3.5 w-3.5 text-current inline-block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                                </span>
                                <span>নিরাপদ ও নির্ভরযোগ্য সেবা</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- PDF.js Script with local and CDN fallback --}}
    <script src="{{ asset('vendor/pdfjs/pdf.min.js') }}" onerror="this.onerror=null;this.src='https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js';"></script>

    <style>
        /* ==========================================================================
           ROKOMARI-STYLE "একটু পড়ে দেখুন" LOOK INSIDE MODAL & BADGE STYLES
           ========================================================================== */
        
        /* 1. Trigger Badge on Book Cover */
        .bb-product-cover-wrap {
            position: relative;
        }

        .bb-look-inside-badge {
            position: absolute;
            top: 14px;
            right: 14px;
            background: #ffffff;
            color: #DC2626;
            border: 1.5px solid #FCA5A5;
            border-radius: 20px;
            padding: 5px 14px;
            font-family: 'Hind Siliguri', sans-serif;
            font-size: 13px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            box-shadow: 0 4px 14px rgba(220, 38, 38, 0.18);
            cursor: pointer;
            z-index: 15;
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
            line-height: 1.2;
            text-decoration: none;
        }

        .bb-look-inside-badge:hover {
            background: #DC2626;
            color: #ffffff;
            border-color: #DC2626;
            box-shadow: 0 6px 18px rgba(220, 38, 38, 0.35);
            transform: translateY(-2px);
        }

        .bb-look-inside-arrow {
            font-size: 14px;
            font-weight: 900;
            line-height: 1;
            transition: transform 0.2s ease;
        }

        .bb-look-inside-badge:hover .bb-look-inside-arrow {
            transform: translateY(2px);
        }

        /* 2. Modal Overlay & Shell */
        .bb-look-inside-modal {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            width: 100%;
            max-width: 100%;
            height: 100%;
            z-index: 99999;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
            box-sizing: border-box;
            user-select: none;
            -webkit-user-select: none;
        }

        .bb-look-inside-modal.active {
            display: flex;
            animation: bbFadeIn 0.25s ease forwards;
        }

        @keyframes bbFadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .bb-look-inside-backdrop {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(15, 23, 42, 0.78);
            backdrop-filter: blur(6px);
            -webkit-backdrop-filter: blur(6px);
        }

        .bb-look-inside-container {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 1200px;
            height: 92vh;
            max-height: 860px;
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.45);
            display: flex;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.2);
            animation: bbScaleIn 0.25s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }

        @keyframes bbScaleIn {
            from { transform: scale(0.95); opacity: 0; }
            to { transform: scale(1); opacity: 1; }
        }

        /* 3. Left Pane (PDF Canvas Viewer) */
        .bb-look-inside-reader-pane {
            flex: 1;
            min-width: 0;
            height: 100%;
            background: #F1F5F9;
            display: flex;
            flex-direction: column;
            border-right: 1px solid #E2E8F0;
            position: relative;
        }

        /* Topbar Controls */
        .bb-reader-topbar {
            height: 52px;
            background: #ffffff;
            border-bottom: 1px solid #E2E8F0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 16px;
            flex-shrink: 0;
            z-index: 10;
        }

        .bb-reader-title-tag {
            display: flex;
            align-items: center;
            gap: 8px;
            font-family: 'Hind Siliguri', sans-serif;
            font-size: 14px;
            font-weight: 700;
            color: #DC2626;
        }

        .bb-reader-page-counter {
            font-family: 'Hind Siliguri', sans-serif;
            font-size: 13.5px;
            color: #475569;
            background: #F8FAFC;
            padding: 4px 12px;
            border-radius: 14px;
            border: 1px solid #E2E8F0;
        }

        .bb-reader-page-counter strong {
            color: #0F172A;
        }

        .bb-reader-zoom-group {
            display: flex;
            align-items: center;
            gap: 4px;
            background: #F8FAFC;
            padding: 3px 6px;
            border-radius: 8px;
            border: 1px solid #E2E8F0;
        }

        .bb-reader-btn {
            background: #ffffff;
            border: 1px solid #CBD5E1;
            color: #334155;
            width: 28px;
            height: 28px;
            border-radius: 6px;
            font-size: 15px;
            font-weight: bold;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.15s ease;
            line-height: 1;
        }

        .bb-reader-btn.fit {
            width: auto;
            padding: 0 8px;
            font-size: 11.5px;
            font-family: 'Hind Siliguri', sans-serif;
        }

        .bb-reader-btn:hover {
            background: #E2E8F0;
            color: #0F172A;
        }

        .bb-reader-zoom-val {
            font-size: 12px;
            font-weight: 600;
            color: #475569;
            min-width: 40px;
            text-align: center;
        }

        .bb-reader-secure-badge {
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 11.5px;
            color: #15803D;
            background: #DCFCE7;
            padding: 4px 9px;
            border-radius: 12px;
            font-family: 'Hind Siliguri', sans-serif;
            font-weight: 600;
        }

        .bb-reader-mobile-close {
            display: none;
            background: #FEE2E2;
            color: #DC2626;
            border: none;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            font-size: 16px;
            font-weight: bold;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }

        /* Continuous Scroll Viewport */
        .bb-reader-scroll-canvas {
            flex: 1;
            overflow-y: auto;
            overflow-x: auto;
            padding: 24px 16px;
            display: flex;
            flex-direction: column;
            align-items: center;
            position: relative;
            scroll-behavior: smooth;
        }

        .bb-reader-loading {
            position: absolute;
            top: 40%;
            left: 50%;
            transform: translate(-50%, -50%);
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 12px;
            font-family: 'Hind Siliguri', sans-serif;
            color: #64748B;
            font-size: 14px;
        }

        .bb-reader-spin-ring {
            width: 42px;
            height: 42px;
            border: 4px solid #CBD5E1;
            border-top-color: #DC2626;
            border-radius: 50%;
            animation: bbSpin 0.8s linear infinite;
        }

        @keyframes bbSpin {
            to { transform: rotate(360deg); }
        }

        .bb-pdf-pages-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 24px;
            width: 100%;
        }

        /* Each Page Card */
        .bb-pdf-page-card {
            position: relative;
            background: #ffffff;
            border-radius: 6px;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.15), 0 8px 10px -6px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            display: inline-block;
            transition: transform 0.2s ease;
        }

        .bb-pdf-page-canvas {
            display: block;
            max-width: 100%;
            height: auto;
            pointer-events: none; /* Prevents saving canvas directly */
        }

        /* Invisible Anti-Drag & Watermark Shield */
        .bb-pdf-page-shield {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 5;
            pointer-events: auto;
            background: transparent;
            cursor: default;
        }

        /* 4. Right Pane (Summary & Cart Card) */
        .bb-look-inside-sidebar-pane {
            width: 360px;
            flex-shrink: 0;
            background: #ffffff;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            position: relative;
        }

        .bb-reader-sidebar-close-row {
            padding: 16px 20px 0;
            display: flex;
            justify-content: flex-end;
        }

        .bb-reader-desktop-close {
            background: transparent;
            border: none;
            color: #64748B;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            font-size: 14.5px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            cursor: pointer;
            padding: 6px 12px;
            border-radius: 8px;
            transition: all 0.15s ease;
        }

        .bb-reader-desktop-close:hover {
            background: #FEE2E2;
            color: #DC2626;
        }

        .bb-close-cross {
            font-size: 16px;
            font-weight: bold;
        }

        .bb-reader-card-body {
            padding: 12px 24px 28px;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
        }

        .bb-reader-thumb-box {
            width: 110px;
            height: 155px;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 8px 18px rgba(0, 0, 0, 0.15);
            margin-bottom: 16px;
            border: 1px solid #E2E8F0;
            flex-shrink: 0;
        }

        .bb-reader-thumb-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .bb-reader-info-box {
            width: 100%;
        }

        .bb-reader-book-title {
            font-family: 'Hind Siliguri', sans-serif;
            font-size: 18px;
            font-weight: 800;
            color: #0F172A;
            line-height: 1.35;
            margin: 0 0 6px;
        }

        .bb-reader-book-author {
            font-family: 'Hind Siliguri', sans-serif;
            font-size: 13.5px;
            color: #64748B;
            margin: 0 0 4px;
        }

        .bb-reader-book-author strong {
            color: #334155;
        }

        .bb-reader-book-publisher {
            font-family: 'Hind Siliguri', sans-serif;
            font-size: 12.5px;
            color: #94A3B8;
            margin: 0 0 16px;
        }

        /* Price Strip (Matches Image 2 exactly!) */
        .bb-reader-price-strip {
            background: #F8FAFC;
            border: 1px solid #E2E8F0;
            border-radius: 12px;
            padding: 12px 14px;
            margin-bottom: 18px;
            display: flex;
            flex-direction: column;
            gap: 4px;
            align-items: center;
        }

        .bb-reader-old-strike {
            font-size: 13px;
            color: #94A3B8;
            text-decoration: line-through;
            font-weight: 600;
        }

        .bb-reader-current-price {
            font-size: 18px;
            font-weight: 800;
            color: #0F172A;
        }

        .bb-reader-savings-badge {
            font-size: 13px;
            font-weight: 700;
            color: #16A34A;
        }

        /* Actions */
        .bb-reader-actions {
            display: flex;
            flex-direction: column;
            gap: 10px;
            width: 100%;
            margin-bottom: 20px;
        }

        .bb-reader-cart-button {
            width: 100%;
            background: linear-gradient(135deg, #C9A84C, #A37C2C);
            color: #181512;
            border: 1px solid #C9A84C;
            border-radius: 12px;
            padding: 12px 18px;
            font-family: 'Hind Siliguri', sans-serif;
            font-size: 15px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            cursor: pointer;
            box-shadow: 0 4px 14px rgba(201, 168, 76, 0.25);
            transition: all 0.2s ease;
        }

        .bb-reader-cart-button:hover {
            background: linear-gradient(135deg, #D4B458, #B38934);
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(201, 168, 76, 0.35);
        }

        .bb-reader-buy-button {
            width: 100%;
            background: #181512;
            color: #FAF5EA;
            border: 1px solid #2C241B;
            border-radius: 12px;
            padding: 11px 16px;
            font-family: 'Hind Siliguri', sans-serif;
            font-size: 14.5px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .bb-reader-buy-button:hover {
            background: #2C241B;
            color: #FAF5EA;
        }

        .bb-reader-buy-button:hover {
            background: #1E293B;
        }

        /* Perks */
        .bb-reader-perks {
            border-top: 1px solid #F1F5F9;
            padding-top: 14px;
            display: flex;
            flex-direction: column;
            gap: 6px;
            align-items: flex-start;
            width: 100%;
        }

        .bb-reader-perk-item {
            display: flex;
            align-items: center;
            gap: 8px;
            font-family: 'Hind Siliguri', sans-serif;
            font-size: 12.5px;
            color: #64748B;
        }

        .bb-perk-icon {
            color: #16A34A;
            font-weight: bold;
        }

        /* ==========================================================================
           100% RESPONSIVE RULES (RULE 8: MOBILE, TABLET & DESKTOP)
           ========================================================================== */
        @media (max-width: 991px) {
            .bb-look-inside-container {
                flex-direction: column;
                height: 96vh;
                max-height: none;
            }

            .bb-look-inside-sidebar-pane {
                width: 100%;
                order: 2;
                border-top: 1px solid #E2E8F0;
                padding: 12px 16px;
                max-height: 220px;
            }

            .bb-reader-sidebar-close-row {
                display: none;
            }

            .bb-reader-mobile-close {
                display: inline-flex;
            }

            .bb-reader-card-body {
                flex-direction: row;
                text-align: left;
                padding: 0;
                gap: 16px;
            }

            .bb-reader-thumb-box {
                width: 70px;
                height: 98px;
                margin-bottom: 0;
            }

            .bb-reader-price-strip {
                flex-direction: row;
                justify-content: space-between;
                padding: 6px 10px;
                margin-bottom: 8px;
            }

            .bb-reader-actions {
                flex-direction: row;
                margin-bottom: 0;
                gap: 8px;
            }

            .bb-reader-cart-button, .bb-reader-buy-button {
                padding: 8px 12px;
                font-size: 13.5px;
            }

            .bb-reader-perks {
                display: none;
            }
        }

        @media (max-width: 640px) {
            .bb-look-inside-modal {
                padding: 0;
            }

            .bb-look-inside-container {
                height: 100vh;
                border-radius: 0;
                border: none;
            }

            .bb-reader-topbar {
                padding: 0 10px;
            }

            .bb-reader-secure-badge {
                display: none;
            }

            .bb-reader-title-tag span {
                display: none;
            }

            .bb-reader-scroll-canvas {
                padding: 12px 6px;
            }

            .bb-look-inside-sidebar-pane {
                padding: 10px 12px;
                max-height: 190px;
            }

            .bb-reader-book-title {
                font-size: 15px;
            }

            .bb-reader-current-price {
                font-size: 15px;
            }
        }
    </style>

    <script>
        (function() {
            // PDF URL from server
            const samplePdfUrl = @json($samplePdfUrl);
            const modal = document.getElementById('bbLookInsideModal');
            const backdrop = document.getElementById('bbLookInsideBackdrop');
            const closeBtnDesktop = document.getElementById('bbBtnCloseDesktop');
            const closeBtnMobile = document.getElementById('bbBtnCloseMobile');
            const container = document.getElementById('bbPdfPagesContainer');
            const loadingState = document.getElementById('bbReaderLoadingState');
            const pageCurrEl = document.getElementById('bbPdfCurrentPage');
            const pageTotalEl = document.getElementById('bbPdfTotalPages');
            const zoomDisplay = document.getElementById('bbPdfZoomDisplay');
            const zoomInBtn = document.getElementById('bbPdfZoomIn');
            const zoomOutBtn = document.getElementById('bbPdfZoomOut');
            const zoomFitBtn = document.getElementById('bbPdfZoomFit');

            let pdfDoc = null;
            let currentScale = 1.0;
            let isLoaded = false;
            let isRendering = false;
            const watermarkUrl = "{{ asset('images/watermark.png') }}";
            let watermarkImg = null;

            function loadWatermark() {
                if (watermarkImg && watermarkImg.complete && watermarkImg.naturalWidth > 0) {
                    return Promise.resolve(watermarkImg);
                }
                return new Promise((resolve) => {
                    const img = new Image();
                    img.crossOrigin = 'anonymous';
                    img.onload = () => {
                        watermarkImg = img;
                        resolve(img);
                    };
                    img.onerror = () => {
                        resolve(null);
                    };
                    img.src = watermarkUrl;
                });
            }

            // Configure PDF.js worker
            if (window.pdfjsLib) {
                window.pdfjsLib.GlobalWorkerOptions.workerSrc = "{{ asset('vendor/pdfjs/pdf.worker.min.js') }}";
            }

            // Open Look Inside Modal
            function openLookInsideModal() {
                if (!modal) return;
                modal.classList.add('active');
                modal.setAttribute('aria-hidden', 'false');
                document.body.style.overflow = 'hidden';

                if (!isLoaded && samplePdfUrl) {
                    loadPdfDocument();
                }
            }

            // Close Look Inside Modal
            function closeLookInsideModal() {
                if (!modal) return;
                modal.classList.remove('active');
                modal.setAttribute('aria-hidden', 'true');
                document.body.style.overflow = '';
            }

            // Load and Render PDF with Canvas & Granthobazar Watermark
            async function loadPdfDocument() {
                if (!window.pdfjsLib) {
                    if (loadingState) {
                        loadingState.innerHTML = '<p class="text-danger">PDF ভিউয়ার লোড হতে ব্যর্থ হয়েছে। অনুগ্রহ করে পেজ রিফ্রেশ করুন।</p>';
                    }
                    return;
                }

                try {
                    if (loadingState) loadingState.style.display = 'flex';
                    if (container) container.innerHTML = '';

                    const loadingTask = window.pdfjsLib.getDocument({
                        url: samplePdfUrl,
                        withCredentials: false
                    });

                    pdfDoc = await loadingTask.promise;
                    isLoaded = true;

                    if (pageTotalEl) {
                        pageTotalEl.textContent = pdfDoc.numPages;
                    }

                    if (loadingState) {
                        loadingState.style.display = 'none';
                    }

                    // Render all pages
                    await renderAllPages();
                } catch (error) {
                    console.error('Error loading sample PDF:', error);
                    if (loadingState) {
                        loadingState.innerHTML = '<p class="text-danger font-weight-bold" style="font-family: sans-serif;">স্যাম্পল পৃষ্ঠা লোড করা সম্ভব হয়নি। অনুগ্রহ করে কিছুক্ষণ পর আবার চেষ্টা করুন।</p>';
                    }
                }
            }

            // Render all pages with watermarks
            async function renderAllPages() {
                if (!pdfDoc || !container) return;
                isRendering = true;
                container.innerHTML = '';

                // Pre-load custom watermark image
                const wmImg = await loadWatermark();

                // Calculate base fit width according to pane width
                const paneWidth = document.getElementById('bbReaderScrollCanvas')?.clientWidth || 600;
                const targetWidth = Math.min(paneWidth - 48, 700) * currentScale;

                for (let pageNum = 1; pageNum <= pdfDoc.numPages; pageNum++) {
                    const page = await pdfDoc.getPage(pageNum);
                    const unscaledViewport = page.getViewport({ scale: 1.0 });
                    const scale = (targetWidth / unscaledViewport.width);
                    const viewport = page.getViewport({ scale: scale });

                    // Page Card Wrapper
                    const card = document.createElement('div');
                    card.className = 'bb-pdf-page-card';
                    card.setAttribute('data-page-num', pageNum);

                    // Canvas
                    const canvas = document.createElement('canvas');
                    canvas.className = 'bb-pdf-page-canvas';
                    const context = canvas.getContext('2d');

                    // Support HiDPI / Retina displays
                    const dpr = window.devicePixelRatio || 1;
                    canvas.width = Math.floor(viewport.width * dpr);
                    canvas.height = Math.floor(viewport.height * dpr);
                    canvas.style.width = Math.floor(viewport.width) + 'px';
                    canvas.style.height = Math.floor(viewport.height) + 'px';

                    context.scale(dpr, dpr);

                    const renderContext = {
                        canvasContext: context,
                        viewport: viewport
                    };

                    await page.render(renderContext).promise;

                    // ==========================================
                    // CUSTOM EMBLEM WATERMARK ON CANVAS
                    // ==========================================
                    if (wmImg && wmImg.naturalWidth > 0) {
                        context.save();
                        context.globalAlpha = 0.22;
                        const wmSize = Math.min(viewport.width * 0.58, viewport.height * 0.58);
                        const wmX = (viewport.width - wmSize) / 2;
                        const wmY = (viewport.height - wmSize) / 2;
                        context.drawImage(wmImg, wmX, wmY, wmSize, wmSize);
                        context.restore();
                    }

                    // Protective Shield over Canvas (Stops direct right-click image saving)
                    const shield = document.createElement('div');
                    shield.className = 'bb-pdf-page-shield';
                    shield.oncontextmenu = () => false;

                    card.appendChild(canvas);
                    card.appendChild(shield);
                    container.appendChild(card);
                }

                isRendering = false;
                setupScrollObserver();
            }

            // Scroll Observer to dynamically update page number
            function setupScrollObserver() {
                const scrollPane = document.getElementById('bbReaderScrollCanvas');
                if (!scrollPane) return;

                scrollPane.addEventListener('scroll', function() {
                    const cards = container.querySelectorAll('.bb-pdf-page-card');
                    const paneTop = scrollPane.getBoundingClientRect().top;

                    cards.forEach(card => {
                        const rect = card.getBoundingClientRect();
                        if (rect.top <= paneTop + 150 && rect.bottom >= paneTop + 50) {
                            const pNum = card.getAttribute('data-page-num');
                            if (pNum && pageCurrEl) {
                                pageCurrEl.textContent = pNum;
                            }
                        }
                    });
                }, { passive: true });
            }

            // Zoom In & Zoom Out
            zoomInBtn?.addEventListener('click', () => {
                if (currentScale < 1.75 && !isRendering) {
                    currentScale = +(currentScale + 0.15).toFixed(2);
                    if (zoomDisplay) zoomDisplay.textContent = Math.round(currentScale * 100) + '%';
                    renderAllPages();
                }
            });

            zoomOutBtn?.addEventListener('click', () => {
                if (currentScale > 0.70 && !isRendering) {
                    currentScale = +(currentScale - 0.15).toFixed(2);
                    if (zoomDisplay) zoomDisplay.textContent = Math.round(currentScale * 100) + '%';
                    renderAllPages();
                }
            });

            zoomFitBtn?.addEventListener('click', () => {
                if (!isRendering) {
                    currentScale = 1.0;
                    if (zoomDisplay) zoomDisplay.textContent = '100%';
                    renderAllPages();
                }
            });

            // Trigger buttons on page
            document.querySelectorAll('.js-open-look-inside').forEach(btn => {
                btn.addEventListener('click', function(e) {
                    e.preventDefault();
                    openLookInsideModal();
                });
            });

            // Close button triggers
            closeBtnDesktop?.addEventListener('click', closeLookInsideModal);
            closeBtnMobile?.addEventListener('click', closeLookInsideModal);
            backdrop?.addEventListener('click', closeLookInsideModal);

            // ==========================================
            // STRICT DOWNLOAD & INSPECTION PROTECTION
            // ==========================================
            document.addEventListener('keydown', function(e) {
                if (!modal || !modal.classList.contains('active')) return;

                // Close on ESC
                if (e.key === 'Escape') {
                    closeLookInsideModal();
                    return;
                }

                // Block Save (Ctrl+S / Cmd+S), Print (Ctrl+P / Cmd+P), View Source (Ctrl+U)
                if ((e.ctrlKey || e.metaKey) && ['s', 'S', 'p', 'P', 'u', 'U'].includes(e.key)) {
                    e.preventDefault();
                    return false;
                }
            });

            // Cart Actions inside Modal (Seamless Integration with show.blade.php)
            document.getElementById('bbReaderModalAddToCartBtn')?.addEventListener('click', function() {
                const mainAddCartBtn = document.querySelector('.js-add-to-cart');
                const label = document.getElementById('bbReaderCartBtnLabel');
                if (mainAddCartBtn) {
                    mainAddCartBtn.click();
                    if (label) label.textContent = 'কার্টে যুক্ত হয়েছে!';
                    setTimeout(() => {
                        if (label) label.textContent = 'ব্যাগে দেখুন →';
                    }, 2500);
                }
            });

            document.getElementById('bbReaderModalBuyNowBtn')?.addEventListener('click', function() {
                const buyNowForm = document.querySelector('.js-buy-now-form');
                if (buyNowForm) {
                    buyNowForm.submit();
                }
            });

        })();
    </script>
@endif

@php
    /** @var \App\DTO\Offer\StorefrontOfferData $offerData */
    $offer = $offerData->offer;
    $images = $offerData->imageUrls(8);
    $currentPrice = $offerData->currentPrice();
    $originalPrice = $offerData->originalPrice();
    $savings = $offerData->savings();
    $heroImage = ($offerData->isCombo() && $offerData->hasCustomImage())
        ? $offerData->customImageUrl()
        : ($images[0] ?? asset('images/fallback-book.webp'));
    $isInStock = $offerData->isInStock();
    $stockText = $isInStock ? 'স্টকে আছে' : 'স্টক শেষ';
    $comboItemsCount = $offer->comboItems ? $offer->comboItems->count() : 0;
    $totalBooksInSet = $offer->comboItems ? $offer->comboItems->sum('quantity') : 0;
    $fullOfferDesc = (string) ($offer->description ?? '');
    $shortOfferDesc = filled($fullOfferDesc) ? \Illuminate\Support\Str::limit(strip_tags($fullOfferDesc), 200) : null;
@endphp

<x-layouts.app
    :title="$offer->name"
    :description="\Illuminate\Support\Str::limit(strip_tags((string) ($offer->description ?: $offer->name)), 155)"
    :canonical="route('offers.show', $offer)">
    <main class="flex-1 pb-16">
        <section class="px-3 py-4 sm:px-6 sm:py-6 md:px-12 md:py-10 w-full max-w-full box-border">
            <div class="mx-auto max-w-[1250px] w-full">
                <nav class="mb-5 flex items-center gap-2 text-[11px] text-gray-500 overflow-x-auto whitespace-nowrap scrollbar-none w-full max-w-full" aria-label="Breadcrumb">
                    <a href="{{ route('index') }}" class="transition hover:text-gold shrink-0">হোম</a>
                    <span aria-hidden="true" class="shrink-0">/</span>
                    <a href="{{ route('offers.index') }}" class="transition hover:text-gold shrink-0">অফার</a>
                    <span aria-hidden="true" class="shrink-0">/</span>
                    <span class="font-bold text-brown shrink-0" aria-current="page">{{ $offer->name }}</span>
                </nav>

                @if ($offerData->isCombo())
                    <!-- Main Combo Boxset Card (Standardized to Granthobazar Master Product View Benchmark) -->
                    <article class="bb-product-card">
                        <div class="bb-product-grid">
                            <!-- Left: Visuals & Cover Presentation -->
                            <section class="bb-product-visuals" aria-label="অফারের ছবি">
                                <div class="bb-product-cover-wrap">
                                    <img id="offer-main-image" src="{{ $heroImage }}"
                                        alt="{{ $offer->name }}" class="bb-product-main-img"
                                        style="margin: 0 auto !important; display: block !important;"
                                        loading="eager" fetchpriority="high"
                                        onerror="this.onerror=null;this.src='{{ asset('images/fallback-book.webp') }}';">

                                    @if ($savings)
                                        <span class="bb-product-discount-badge">
                                            {{ $offerData->badge() ?: 'বিশেষ অফার' }}
                                        </span>
                                    @endif
                                </div>

                                @if (count($images) > 1)
                                    <div class="bb-product-thumbnails" aria-label="কম্বোর বইসমূহ">
                                        @foreach ($images as $thumb)
                                            <button type="button"
                                                class="bb-product-thumb-btn {{ $loop->first ? 'active' : '' }}"
                                                onclick="document.getElementById('offer-main-image').src='{{ $thumb }}'; document.querySelectorAll('.bb-product-thumb-btn').forEach(b => b.classList.remove('active')); this.classList.add('active');"
                                                aria-label="ছবি {{ $loop->iteration }} দেখুন">
                                                <img src="{{ $thumb }}" alt="" style="width: 100%; height: 100%; object-fit: cover; border-radius: 6px;" loading="lazy">
                                            </button>
                                        @endforeach
                                    </div>
                                @endif
                            </section>

                            <!-- Right: Info, Pricing & Actions Suite -->
                            <section class="bb-product-info">
                                <!-- Category & Stock Badges -->
                                <div class="bb-product-tag-row">
                                    <span class="bb-prod-category-pill">
                                        {{ $offerData->kindLabel() }}
                                    </span>

                                    @if ($isInStock)
                                        <span class="bb-prod-stock-pill inline-flex items-center gap-1">
                                            <svg class="h-3 w-3 text-emerald-600 inline-block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                                <polyline points="20 6 9 17 4 12"></polyline>
                                            </svg>
                                            <span>{{ $stockText }}</span>
                                        </span>
                                    @else
                                        <span class="bb-prod-stock-pill out-of-stock inline-flex items-center gap-1">
                                            <svg class="h-3 w-3 inline-block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                                            <span>{{ $stockText }}</span>
                                        </span>
                                    @endif

                                    <span class="bb-prod-category-pill inline-flex items-center gap-1" style="background: #FFFBEB; border-color: #FDE68A; color: #92400E;">
                                        <svg class="h-3.5 w-3.5 inline-block text-[#92400E]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
                                        <span>{{ $comboItemsCount }}টি বইয়ের বক্সসেট</span>
                                    </span>
                                </div>

                                <!-- Title -->
                                <h1 class="bb-product-title">
                                    {{ $offer->name }}
                                </h1>

                                <!-- Sub-meta: Sets & items -->
                                <div class="bb-product-author-row flex-wrap gap-y-1">
                                    <span>সেটের বই: <strong class="bb-product-author-link">{{ $comboItemsCount }}টি বিভিন্ন বই (মোট {{ $totalBooksInSet }} কপি)</strong></span>
                                    <span style="color: #C9A84C;">•</span>
                                    <span>ন্যূনতম অর্ডার: <strong style="color: #181512;">{{ $offer->minimum_quantity }} সেট</strong></span>
                                </div>

                                <!-- Price Box -->
                                <div class="bb-product-price-box">
                                    @if ($currentPrice)
                                        <span class="bb-product-current-price">
                                            {{ $currentPrice }}
                                        </span>
                                        @if ($originalPrice)
                                            <span class="bb-product-compare-price">
                                                {{ $originalPrice }}
                                            </span>
                                        @endif
                                        @if ($savings)
                                            <span class="bb-savings-pill">
                                                {{ $savings }} সাশ্রয়
                                            </span>
                                        @endif
                                    @else
                                        <span class="bb-product-current-price" style="font-size: 20px;">
                                            শর্ত পূরণ হলে স্বয়ংক্রিয় ছাড়
                                        </span>
                                    @endif
                                </div>

                                <!-- Quick Specs Strip -->
                                <div class="bb-quick-specs-strip">
                                    <span class="bb-quick-spec-item">
                                        <span>ধরন:</span>
                                        <strong>{{ $offerData->kindLabel() }}</strong>
                                    </span>
                                    <span class="bb-quick-spec-item">
                                        <span>সময়সীমা:</span>
                                        <strong>{{ $offerData->availabilityLabel() }}</strong>
                                    </span>
                                    <span class="bb-quick-spec-item">
                                        <span>ন্যূনতম পরিমাণ:</span>
                                        <strong>{{ $offer->minimum_quantity }} সেট</strong>
                                    </span>
                                    @if ($offer->minimum_subtotal !== null)
                                        <span class="bb-quick-spec-item">
                                            <span>ন্যূনতম বিল:</span>
                                            <strong>{{ $offerData->currencyPrefix() }}{{ number_format((float) $offer->minimum_subtotal, 0) }}</strong>
                                        </span>
                                    @endif
                                    <span class="bb-quick-spec-item">
                                        <span>আগের ছাড়কৃত পণ্য:</span>
                                        <strong>{{ $offer->applies_to_sale_products ? 'অন্তর্ভুক্ত' : 'প্রযোজ্য নয়' }}</strong>
                                    </span>
                                </div>

                                <!-- Short Description (Clean summary with jump to tab) -->
                                @if ($shortOfferDesc)
                                    <p style="font-family: 'Hind Siliguri', sans-serif; font-size: 14.5px; line-height: 1.7; color: #4A4033; padding: 12px 0; border-top: 1px solid #EBE5D8; border-bottom: 1px solid #EBE5D8; margin-bottom: 18px;">
                                        {{ $shortOfferDesc }}
                                        @if (mb_strlen(strip_tags($fullOfferDesc)) > 200)
                                            <a href="#offer-tabs-section" onclick="document.getElementById('offer-tabs-section')?.scrollIntoView({behavior: 'smooth'})"
                                               style="display: inline-flex; align-items: center; gap: 4px; font-weight: 700; color: #9A7318; text-decoration: none; margin-left: 6px; cursor: pointer; white-space: nowrap;"
                                               class="hover:underline" title="সম্পূর্ণ বিবরণ পড়ুন">
                                                <span>আরও দেখুন...</span>
                                                <span aria-hidden="true">↓</span>
                                            </a>
                                        @endif
                                    </p>
                                @endif

                                <!-- Order Actions -->
                                @if ($isInStock)
                                    <div class="space-y-4 pt-1">
                                        <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 14px; margin-bottom: 16px;">
                                            <span style="font-family: 'Hind Siliguri', sans-serif; font-size: 14px; font-weight: 700; color: #181512;">পরিমাণ:</span>
                                            <div class="bb-qty-box">
                                                <button type="button" class="bb-qty-btn" onclick="const q=document.getElementById('combo-quantity-input'); if(q && parseInt(q.value) > parseInt(q.min)) { q.value=parseInt(q.value)-1; updateComboQty(q.value); }">−</button>
                                                <input id="combo-quantity-input" type="number" inputmode="numeric" min="{{ max(1, (int) $offer->minimum_quantity) }}" max="20" value="{{ max(1, (int) $offer->minimum_quantity) }}"
                                                       class="bb-qty-input" onchange="updateComboQty(this.value)" aria-label="কম্বো পরিমাণ">
                                                <button type="button" class="bb-qty-btn" onclick="const q=document.getElementById('combo-quantity-input'); if(q && parseInt(q.value) < 20) { q.value=parseInt(q.value)+1; updateComboQty(q.value); }">+</button>
                                            </div>
                                            <span style="font-family: 'Hind Siliguri', sans-serif; font-size: 12.5px; font-weight: 600; color: #8A7E6E;">
                                                (প্রতি সেটে {{ $totalBooksInSet }}টি বই)
                                            </span>
                                        </div>

                                        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 12px;">
                                            <button type="button"
                                                    id="btn-combo-add-cart"
                                                    data-combo-add="{{ $offer->id }}"
                                                    data-combo-quantity="{{ max(1, (int) $offer->minimum_quantity) }}"
                                                    class="bb-btn-add-cart"
                                                    aria-label="কম্বো কার্টে যোগ করুন">
                                                <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                                                </svg>
                                                <span>কম্বো কার্টে যোগ করুন</span>
                                            </button>

                                            <button type="button"
                                                    id="btn-combo-buy-now"
                                                    data-combo-buy-now="{{ $offer->id }}"
                                                    data-combo-quantity="{{ max(1, (int) $offer->minimum_quantity) }}"
                                                    class="bb-btn-buy-now"
                                                    aria-label="সরাসরি অর্ডার করুন">
                                                <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                                </svg>
                                                <span>সরাসরি অর্ডার করুন</span>
                                            </button>
                                        </div>
                                    </div>
                                @else
                                    <div style="background: #FEF2F2; border: 1.5px solid #FECACA; border-radius: 14px; padding: 16px 20px; font-family: 'Hind Siliguri', sans-serif; font-size: 14.5px; font-weight: 700; color: #991B1B;">
                                        বর্তমানে এই কম্বোর নির্দিষ্ট কিছু বই স্টকে নেই। স্টক আপডেট হলে আবার অর্ডার করা যাবে।
                                    </div>
                                @endif

                                <!-- Trust Pillars -->
                                <div class="bb-product-trust-row">
                                    <div class="bb-product-trust-item">
                                        <svg width="18" height="18" fill="none" stroke="#C9A84C" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                        </svg>
                                        <span>১০০% আসল বই</span>
                                    </div>
                                    <div class="bb-product-trust-item">
                                        <svg width="18" height="18" fill="none" stroke="#C9A84C" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"/>
                                        </svg>
                                        <span>সারাদেশে দ্রুত ডেলিভারি</span>
                                    </div>
                                    <div class="bb-product-trust-item">
                                        <svg width="18" height="18" fill="none" stroke="#C9A84C" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                                        </svg>
                                        <span>ক্যাশ অন ডেলিভারি</span>
                                    </div>
                                </div>

                                <!-- Social Share -->
                                <div class="bb-share-row">
                                    <span style="font-weight: 700; color: #181512;">শেয়ার করুন:</span>
                                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" target="_blank"
                                        rel="noopener noreferrer" class="bb-share-btn bb-share-fb">
                                        <svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                                        Facebook
                                    </a>
                                    <a href="https://api.whatsapp.com/send?text={{ urlencode($offer->name . ' - ' . url()->current()) }}" target="_blank"
                                        rel="noopener noreferrer" class="bb-share-btn bb-share-wa">
                                        <svg width="14" height="14" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
                                        WhatsApp
                                    </a>
                                </div>
                            </section>
                        </div>
                    </article>
                @else
                    <!-- Campaign / Special Discount Collection Header -->
                    <div class="bb-product-card" style="padding: 24px 32px; background: linear-gradient(135deg, #FFFDF9 0%, #FBF6EC 100%); border: 1.5px solid #E6D7B8;">
                        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                            <div class="space-y-3">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="bb-prod-category-pill" style="background: #181512; color: #FAF5EA; border-color: #181512;">
                                        {{ $offerData->kindLabel() }}
                                    </span>
                                    <span style="display: inline-flex; align-items: center; border-radius: 9999px; background: #B91C1C; color: #FFFFFF; font-size: 12px; font-weight: 700; padding: 4px 12px; line-height: 1.2;">
                                        {{ $offerData->badge() ?: 'বিশেষ ছাড়' }}
                                    </span>
                                    <span class="inline-flex items-center gap-1.5 rounded-full border border-[#BAE6FD] bg-[#F0F9FF] px-3 py-1 text-xs font-bold text-[#0284C7]">
                                        <svg class="h-3.5 w-3.5 inline-block text-[#0284C7]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><circle cx="7" cy="7" r="1.5" fill="currentColor"/></svg>
                                        <span>{{ $offerData->productCountLabel() }}</span>
                                    </span>
                                </div>

                                <h1 class="font-sans text-2xl sm:text-3xl font-bold text-[#181512] leading-tight">
                                    {{ $offer->name }}
                                </h1>

                                <p class="text-sm text-[#5C5243] leading-relaxed max-w-3xl" style="font-family: 'Hind Siliguri', sans-serif;">
                                    এই অফারে মোট <strong class="text-[#8C6314]">{{ number_format($offerData->eligibleProductCount) }}টি</strong> বই অন্তর্ভুক্ত রয়েছে। প্রতিটি বইয়ের ওপর বিশেষ ছাড় প্রযোজ্য রয়েছে। পছন্দের বইগুলো ব্যাগে যুক্ত করে এখনই অর্ডার করুন।
                                </p>

                                <div class="bb-quick-specs-strip" style="margin-top: 10px;">
                                    <span class="bb-quick-spec-item">
                                        <span>সময়সীমা:</span>
                                        <strong>{{ $offerData->availabilityLabel() }}</strong>
                                    </span>
                                    <span class="bb-quick-spec-item">
                                        <span>ন্যূনতম পরিমাণ:</span>
                                        <strong>{{ $offer->minimum_quantity }} টি</strong>
                                    </span>
                                    @if ($offer->minimum_subtotal !== null)
                                        <span class="bb-quick-spec-item">
                                            <span>ন্যূনতম বিল:</span>
                                            <strong>{{ $offerData->currencyPrefix() }}{{ number_format((float) $offer->minimum_subtotal, 0) }}</strong>
                                        </span>
                                    @endif
                                    <span class="bb-quick-spec-item">
                                        <span>আগের ছাড়কৃত পণ্য:</span>
                                        <strong>{{ $offer->applies_to_sale_products ? 'অন্তর্ভুক্ত' : 'প্রযোজ্য নয়' }}</strong>
                                    </span>
                                </div>
                            </div>

                            <div class="flex flex-col sm:flex-row md:flex-col gap-3 shrink-0 self-start md:self-center">
                                <button type="button" data-cart-open class="bb-btn-add-cart" style="padding: 10px 22px; font-size: 13.5px;">
                                    <svg width="17" height="17" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                                    </svg>
                                    <span>ব্যাগ দেখুন</span>
                                </button>
                                <a href="{{ route('offers.index') }}" class="bb-btn-buy-now" style="padding: 10px 22px; font-size: 13.5px; text-decoration: none; justify-content: center;">
                                    <span>সব অফার দেখুন →</span>
                                </a>
                                <a href="#offer-tabs-section"
                                   onclick="document.getElementById('offer-tabs-section')?.scrollIntoView({behavior: 'smooth'})"
                                   class="text-center text-xs font-semibold text-[#8C6314] hover:underline pt-1"
                                   style="text-decoration: none;">
                                    শর্তাবলি ও বিবরণ দেখুন ↓
                                </a>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </section>

        <section class="px-6 md:px-12">
            <div class="mx-auto max-w-[1250px]">
                <div class="mb-7 border-b border-gold/50 pb-4">
                    <span class="text-[10px] font-extrabold uppercase tracking-[0.16em] text-gold">
                        {{ $offerData->isCombo() ? 'Bundle contents' : 'Eligible products' }}
                    </span>
                    <h2 class="mt-1 font-display text-2xl font-bold text-brown">
                        {{ $offerData->isCombo() ? 'এই কম্বোতে যা থাকছে' : 'এই ছাড়ের অন্তর্ভুক্ত পণ্য' }}
                    </h2>
                    <p class="mt-2 max-w-2xl text-xs leading-6 text-gray-500">
                        প্রয়োজনীয় পরিমাণ কার্টে যোগ করলে যোগ্য অফার checkout-এ সার্ভার থেকে স্বয়ংক্রিয়ভাবে যাচাই ও প্রয়োগ হবে।
                    </p>
                </div>

                @if ($offerData->isCombo())
                    <!-- Product Packages / Rokomari Style List Table -->
                    <div class="overflow-hidden rounded-2xl border border-[#E8DFD0] bg-white shadow-xs">
                        <!-- Desktop / Tablet Table View (hidden on mobile < 640px) -->
                        <div class="hidden sm:block overflow-x-auto">
                            <table class="w-full text-left border-collapse" style="font-family: 'Hind Siliguri', sans-serif;">
                                <thead>
                                    <tr class="border-b border-[#EBE3D3] bg-[#FAF7F0] text-[13px] font-bold text-[#6D5D4B]">
                                        <th class="py-3.5 px-4 text-center w-14">#</th>
                                        <th class="py-3.5 px-4 w-20 text-center">কভার</th>
                                        <th class="py-3.5 px-4">বইয়ের নাম ও বিবরণ</th>
                                        <th class="py-3.5 px-4 text-center w-32">সেটে পরিমাণ</th>
                                        <th class="py-3.5 px-4 text-right w-36">নিয়মিত মূল্য (MRP)</th>
                                        <th class="py-3.5 px-4 text-center w-28">স্টক অবস্থা</th>
                                        <th class="py-3.5 px-4 text-center w-28">অ্যাকশন</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-[#F2ECE1] text-sm">
                                    @foreach ($offer->comboItems as $comboItem)
                                        @php
                                            $product = $comboItem->product;
                                            if ($product === null) continue;
                                            $isItemOutOfStock = in_array((int) $product->id, $offerData->outOfStockProductIds(), true);
                                            $cardImage = $product->primaryImage;
                                            $rawPath = $cardImage?->path ?: ($cardImage?->url ?: null);
                                            $thumbUrl = $rawPath
                                                ? image_thumb($rawPath, 120, 160, 80, 'webp')
                                                : asset('images/fallback-book.webp');
                                            $primaryAuthor = $product->authors->first();
                                            $hasDiscount = $product->compare_at_price && (float) $product->compare_at_price > (float) $product->price;
                                        @endphp
                                        <tr class="transition hover:bg-[#FDFBF7]">
                                            <td class="py-3.5 px-4 text-center text-xs font-bold text-[#8C7E6D]">
                                                {{ $loop->iteration }}
                                            </td>
                                            <td class="py-3.5 px-4 text-center">
                                                <a href="{{ route('products.show', $product) }}" class="inline-block" title="{{ $product->name }}">
                                                    <div class="h-16 w-11 overflow-hidden rounded-md border border-[#EBE3D3] bg-[#FAF7F0] p-0.5 shadow-2xs">
                                                        <img src="{{ $thumbUrl }}" alt="{{ $product->name }}" class="h-full w-full object-cover rounded-sm" loading="lazy">
                                                    </div>
                                                </a>
                                            </td>
                                            <td class="py-3.5 px-4">
                                                <a href="{{ route('products.show', $product) }}" class="font-bold text-[#181512] hover:text-[#9A7318] transition line-clamp-1 text-sm md:text-[14.5px]">
                                                    {{ $product->name }}
                                                </a>
                                                <div class="mt-1 flex flex-wrap items-center gap-2 text-xs text-[#786C5E]">
                                                    @if ($primaryAuthor)
                                                        <span>লেখক: <a href="{{ route('authors.show', $primaryAuthor->slug) }}" class="font-semibold text-[#8C6314] hover:underline">{{ $primaryAuthor->name_bn ?: $primaryAuthor->name }}</a></span>
                                                    @endif
                                                    @if ($product->publisher)
                                                        <span class="text-[#D4AF37]">•</span>
                                                        <span>{{ $product->publisher->name }}</span>
                                                    @endif
                                                </div>
                                            </td>
                                            <td class="py-3.5 px-4 text-center">
                                                <span class="inline-flex items-center rounded-full bg-[#FAF5EA] border border-[#E5D7BE] px-2.5 py-0.5 text-xs font-bold text-[#8C6314]">
                                                    ১ সেটে {{ $comboItem->quantity }} কপি
                                                </span>
                                            </td>
                                            <td class="py-3.5 px-4 text-right font-mono">
                                                <span class="text-sm font-black text-[#181512]">
                                                    {{ strtoupper((string) $product->currency) === 'BDT' ? '৳ ' : $product->currency.' ' }}{{ number_format((float) $product->price, 0) }}
                                                </span>
                                                @if ($hasDiscount)
                                                    <span class="block text-[11px] text-[#A39682] line-through">
                                                        ৳ {{ number_format((float) $product->compare_at_price, 0) }}
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="py-3.5 px-4 text-center">
                                                @if ($isItemOutOfStock)
                                                    <span class="inline-flex items-center gap-1 rounded-full bg-rose-50 border border-rose-200 px-2.5 py-0.5 text-[11px] font-bold text-rose-700">
                                                        <span class="h-1.5 w-1.5 rounded-full bg-rose-600"></span>
                                                        স্টক শেষ
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 border border-emerald-200 px-2.5 py-0.5 text-[11px] font-bold text-emerald-700">
                                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-600"></span>
                                                        স্টকে আছে
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="py-3.5 px-4 text-center">
                                                <a href="{{ route('products.show', $product) }}" class="inline-flex items-center gap-1 text-xs font-bold text-[#9A7318] hover:text-[#181512] transition">
                                                    <span>বিস্তারিত</span>
                                                    <span aria-hidden="true">→</span>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Mobile Card List View (< 640px) -->
                        <div class="sm:hidden divide-y divide-[#F2ECE1]">
                            @foreach ($offer->comboItems as $comboItem)
                                @php
                                    $product = $comboItem->product;
                                    if ($product === null) continue;
                                    $isItemOutOfStock = in_array((int) $product->id, $offerData->outOfStockProductIds(), true);
                                    $cardImage = $product->primaryImage;
                                    $rawPath = $cardImage?->path ?: ($cardImage?->url ?: null);
                                    $thumbUrl = $rawPath
                                        ? image_thumb($rawPath, 120, 160, 80, 'webp')
                                        : asset('images/fallback-book.webp');
                                    $primaryAuthor = $product->authors->first();
                                    $hasDiscount = $product->compare_at_price && (float) $product->compare_at_price > (float) $product->price;
                                @endphp
                                <div class="p-3.5 flex items-start gap-3 bg-white">
                                    <a href="{{ route('products.show', $product) }}" class="shrink-0">
                                        <div class="h-20 w-14 overflow-hidden rounded-md border border-[#EBE3D3] bg-[#FAF7F0] p-0.5 shadow-2xs">
                                            <img src="{{ $thumbUrl }}" alt="{{ $product->name }}" class="h-full w-full object-cover rounded-sm" loading="lazy">
                                        </div>
                                    </a>
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-start justify-between gap-2">
                                            <a href="{{ route('products.show', $product) }}" class="block font-bold text-[#181512] hover:text-[#9A7318] text-sm line-clamp-2 leading-snug">
                                                {{ $product->name }}
                                            </a>
                                            <span class="inline-flex items-center rounded-full bg-[#FAF5EA] border border-[#E5D7BE] px-2 py-0.5 text-[10px] font-bold text-[#8C6314] shrink-0">
                                                {{ $comboItem->quantity }} কপি
                                            </span>
                                        </div>
                                        @if ($primaryAuthor)
                                            <p class="text-xs text-[#786C5E] mt-1 line-clamp-1">
                                                লেখক: <span class="font-semibold text-[#8C6314]">{{ $primaryAuthor->name_bn ?: $primaryAuthor->name }}</span>
                                            </p>
                                        @endif
                                        <div class="mt-2.5 flex items-center justify-between gap-2 flex-wrap">
                                            <div class="flex items-center gap-2">
                                                <span class="text-xs font-black text-[#181512] font-mono">
                                                    ৳ {{ number_format((float) $product->price, 0) }}
                                                </span>
                                                @if ($hasDiscount)
                                                    <span class="text-[10px] text-[#A39682] line-through font-mono">
                                                        ৳ {{ number_format((float) $product->compare_at_price, 0) }}
                                                    </span>
                                                @endif
                                            </div>
                                            <div>
                                                @if ($isItemOutOfStock)
                                                    <span class="text-[10px] font-bold text-rose-700 bg-rose-50 px-2 py-0.5 rounded-full border border-rose-200">স্টক শেষ</span>
                                                @else
                                                    <a href="{{ route('products.show', $product) }}" class="text-[11px] font-bold text-[#9A7318] hover:underline">বিস্তারিত →</a>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @else
                    @php
                        $offerRoute = route('offers.show', $offer);
                        $activeOfferFilterCount = 0;
                        if (filled($filters['search'] ?? '')) $activeOfferFilterCount++;
                        if (filled($filters['category'] ?? '')) $activeOfferFilterCount++;
                        if (filled($filters['author'] ?? '')) $activeOfferFilterCount++;
                        if (filled($filters['publisher'] ?? '')) $activeOfferFilterCount++;
                        if (filled($filters['min_price'] ?? null)) $activeOfferFilterCount++;
                        if (filled($filters['max_price'] ?? null)) $activeOfferFilterCount++;
                        if (($filters['stock'] ?? '') === 'in_stock') $activeOfferFilterCount++;
                    @endphp

                    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
                        <!-- Desktop Left Filter Sidebar -->
                        <aside class="hidden lg:block lg:sticky lg:top-28 lg:col-span-3 h-fit">
                            <div class="bb-filter-aside">
                                <div class="bb-filter-header">
                                    <div class="bb-filter-title">
                                        <svg style="width: 16px; height: 16px; color: #8A6315;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path>
                                        </svg>
                                        <span>ফিল্টার ও অনুসন্ধান</span>
                                    </div>
                                    <a href="{{ $offerRoute }}" class="bb-filter-reset">রিসেট</a>
                                </div>

                            <form id="offer-filter-form" method="GET" action="{{ $offerRoute }}" class="flex flex-col gap-5">
                                <input type="hidden" name="sort" value="{{ $filters['sort'] ?? 'best_selling' }}" id="offer-sort-value">
                                <input type="hidden" name="per_page" value="{{ request('per_page', 24) }}">

                                <!-- Search -->
                                <div class="bb-filter-group">
                                    <label for="offer-book-search" class="bb-filter-label">বইয়ের নাম দিয়ে খুঁজুন</label>
                                    <div class="bb-filter-input-wrap">
                                        <input id="offer-book-search"
                                               type="search"
                                               name="search"
                                               value="{{ $filters['search'] ?? '' }}"
                                               maxlength="120"
                                               placeholder="বইয়ের নাম, লেখক..."
                                               class="bb-filter-input-text">
                                        <svg class="bb-filter-input-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                        </svg>
                                    </div>
                                </div>

                                <!-- Category -->
                                @if ($categories->isNotEmpty())
                                    <div class="bb-filter-group">
                                        <label for="offer-category" class="bb-filter-label">বিষয় ও ক্যাটাগরি</label>
                                        <select id="offer-category" name="category" class="bb-filter-select" onchange="this.form.submit()">
                                            <option value="">সকল বিষয় ও ক্যাটাগরি</option>
                                            @foreach ($categories as $cat)
                                                <option value="{{ $cat->slug }}" @selected(($filters['category'] ?? '') === $cat->slug)>
                                                    {{ $cat->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                @endif

                                <!-- Author -->
                                @if ($authors->isNotEmpty())
                                    <div class="bb-filter-group">
                                        <label for="offer-author" class="bb-filter-label">লেখক</label>
                                        <select id="offer-author" name="author" class="bb-filter-select" onchange="this.form.submit()">
                                            <option value="">সকল লেখক</option>
                                            @foreach ($authors as $auth)
                                                <option value="{{ $auth->slug }}" @selected(($filters['author'] ?? '') === $auth->slug)>
                                                    {{ $auth->name_bn ?: $auth->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                @endif

                                <!-- Publisher -->
                                @if ($publishers->isNotEmpty())
                                    <div class="bb-filter-group">
                                        <label for="offer-publisher" class="bb-filter-label">প্রকাশনী</label>
                                        <select id="offer-publisher" name="publisher" class="bb-filter-select" onchange="this.form.submit()">
                                            <option value="">সকল প্রকাশনী</option>
                                            @foreach ($publishers as $pub)
                                                <option value="{{ $pub->id }}" @selected((string) ($filters['publisher'] ?? '') === (string) $pub->id)>
                                                    {{ $pub->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                @endif

                                <!-- Price Range -->
                                <div class="bb-filter-group">
                                    <span class="bb-filter-label">মূল্য পরিসর</span>
                                    <div class="bb-price-range-grid">
                                        <div>
                                            <span class="bb-price-input-label">সর্বনিম্ন</span>
                                            <div class="bb-price-input-box">
                                                <span class="bb-price-currency">৳</span>
                                                <input type="number"
                                                       name="min_price"
                                                       min="0"
                                                       step="1"
                                                       value="{{ $filters['min_price'] ?? '' }}"
                                                       placeholder="{{ (int) floor($priceBounds['min'] ?? 0) }}"
                                                       class="bb-price-input">
                                            </div>
                                        </div>
                                        <div>
                                            <span class="bb-price-input-label">সর্বোচ্চ</span>
                                            <div class="bb-price-input-box">
                                                <span class="bb-price-currency">৳</span>
                                                <input type="number"
                                                       name="max_price"
                                                       min="0"
                                                       step="1"
                                                       value="{{ $filters['max_price'] ?? '' }}"
                                                       placeholder="{{ (int) ceil($priceBounds['max'] ?? 0) }}"
                                                       class="bb-price-input">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- In Stock Toggle -->
                                <div class="bb-filter-group pt-1 border-t border-[#F4EFE4]">
                                    <label class="bb-filter-checkbox-label">
                                        <input type="checkbox"
                                               name="stock"
                                               value="in_stock"
                                               @checked(($filters['stock'] ?? '') === 'in_stock')
                                               onchange="this.form.submit()"
                                               class="bb-filter-checkbox">
                                        <span>শুধু স্টকে থাকা বই</span>
                                    </label>
                                </div>

                                <button type="submit" class="bb-filter-submit-btn">
                                    <span>ফিল্টার প্রয়োগ করুন</span>
                                </button>
                            </form>
                            </div>
                        </aside>

                        <!-- Right Catalog Area -->
                        <section class="space-y-5 lg:col-span-9" aria-label="Books">
                            <!-- Mobile Action Toolbar -->
                            <div class="bb-catalog-mobile-toolbar lg:hidden">
                                <button type="button"
                                        id="open-mobile-offer-filter-btn"
                                        class="bb-catalog-mobile-filter-btn"
                                        aria-label="ফিল্টার ওপেন করুন">
                                    <svg class="w-4 h-4 text-[#C9A84C]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path>
                                    </svg>
                                    <span>ফিল্টার</span>
                                    @if ($activeOfferFilterCount > 0)
                                        <span class="bb-filter-count-badge">{{ $activeOfferFilterCount }}</span>
                                    @endif
                                </button>

                                <div class="bb-catalog-mobile-sort-wrap">
                                    <select id="mobile-offer-sort-control" class="bb-catalog-mobile-sort-select" aria-label="বই সাজান">
                                        <option value="best_selling" @selected(($filters['sort'] ?? 'best_selling') === 'best_selling')>সর্বোচ্চ বিক্রিত</option>
                                        <option value="newest" @selected(($filters['sort'] ?? '') === 'newest')>নতুন প্রকাশিত</option>
                                        <option value="rating_desc" @selected(($filters['sort'] ?? '') === 'rating_desc')>সর্বোচ্চ রেটিং ও রিভিউ</option>
                                        <option value="price_asc" @selected(($filters['sort'] ?? '') === 'price_asc')>মূল্য: কম থেকে বেশি</option>
                                        <option value="price_desc" @selected(($filters['sort'] ?? '') === 'price_desc')>মূল্য: বেশি থেকে কম</option>
                                        <option value="name_asc" @selected(($filters['sort'] ?? '') === 'name_asc')>নাম: অ থেকে হ</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Desktop Sort & Counter Toolbar -->
                            <div class="bb-catalog-toolbar hidden lg:flex">
                                <p class="bb-catalog-counter">
                                    মোট <strong>{{ $products->total() }}</strong> টি বই পাওয়া গেছে
                                </p>
                                <div class="bb-catalog-controls">
                                    <div class="bb-catalog-select-wrap">
                                        <label for="offer-catalog-sort" class="bb-catalog-label">সাজান:</label>
                                        <select id="offer-catalog-sort"
                                                class="bb-catalog-select"
                                                onchange="document.getElementById('offer-sort-value').value=this.value; document.getElementById('offer-filter-form').submit();">
                                            <option value="best_selling" @selected(($filters['sort'] ?? 'best_selling') === 'best_selling')>সর্বোচ্চ বিক্রিত</option>
                                            <option value="newest" @selected(($filters['sort'] ?? '') === 'newest')>নতুন প্রকাশিত</option>
                                            <option value="rating_desc" @selected(($filters['sort'] ?? '') === 'rating_desc')>সর্বোচ্চ রেটিং ও রিভিউ</option>
                                            <option value="price_asc" @selected(($filters['sort'] ?? '') === 'price_asc')>মূল্য: কম থেকে বেশি</option>
                                            <option value="price_desc" @selected(($filters['sort'] ?? '') === 'price_desc')>মূল্য: বেশি থেকে কম</option>
                                            <option value="name_asc" @selected(($filters['sort'] ?? '') === 'name_asc')>নাম: অ থেকে হ</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            @if ($products->isNotEmpty())
                                <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-3 xl:grid-cols-4" style="column-gap: 16px; row-gap: 28px;">
                                    @foreach ($products as $product)
                                        @include('components._product-card', [
                                            'product' => $product,
                                            'quote' => $offerData->productQuotes->get($product->getKey()),
                                            'offer' => $offer,
                                        ])
                                    @endforeach
                                </div>

                                @if ($products->hasPages())
                                    <div class="mt-8 rounded-2xl border border-[#EBE1CF] bg-white p-3.5 shadow-xs">
                                        {{ $products->onEachSide(1)->links('components.pagination') }}
                                    </div>
                                @endif
                            @else
                                <div class="rounded-2xl border border-dashed border-[#E6D7B8] bg-white px-6 py-16 text-center">
                                    <p class="font-display text-xl font-bold text-[#181512]">ফিল্টার অনুযায়ী কোনো বই পাওয়া যায়নি</p>
                                    <p class="mt-2 text-sm text-[#786C5E]">অনুগ্রহ করে অন্য ফিল্টার চেষ্টা করুন অথবা ফিল্টার রিসেট করুন।</p>
                                    <a href="{{ $offerRoute }}" class="mt-5 inline-flex items-center gap-2 rounded-xl bg-[#181512] px-5 py-2.5 text-sm font-bold text-[#FAF5EA] transition hover:bg-[#322C26]" style="text-decoration: none;">
                                        <span>ফিল্টার রিসেট করুন</span>
                                    </a>
                                </div>
                            @endif
                        </section>
                    </div>

                    <!-- Mobile Off-Canvas Filter Drawer -->
                    <div id="mobile-offer-filter-drawer" class="bb-filter-drawer hidden" aria-hidden="true">
                        <div class="bb-filter-drawer-backdrop" id="mobile-offer-filter-backdrop"></div>
                        <div class="bb-filter-drawer-panel">
                            <div class="bb-filter-drawer-header">
                                <h3 class="bb-filter-title">
                                    <svg class="w-4 h-4 text-[#C9A84C]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path>
                                    </svg>
                                    <span>ফিল্টার ও অনুসন্ধান</span>
                                </h3>
                                <div class="flex items-center gap-3">
                                    <a href="{{ $offerRoute }}" class="bb-filter-reset">রিসেট</a>
                                    <button type="button" id="close-mobile-offer-filter-btn" class="bb-filter-drawer-close" aria-label="বন্ধ করুন">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                    </button>
                                </div>
                            </div>

                            <div class="bb-filter-drawer-body">
                                <form id="mobile-offer-filter-form" method="GET" action="{{ $offerRoute }}" class="flex flex-col gap-4">
                                    <input type="hidden" name="sort" value="{{ $filters['sort'] ?? 'best_selling' }}" id="mobile-offer-filter-sort-value">
                                    <input type="hidden" name="per_page" value="{{ request('per_page', 24) }}">

                                    <div class="bb-filter-group">
                                        <label for="mobile-offer-book-search" class="bb-filter-label">বইয়ের নাম দিয়ে খুঁজুন</label>
                                        <div class="bb-filter-input-wrap">
                                            <input id="mobile-offer-book-search" type="search" name="search" value="{{ $filters['search'] ?? '' }}" maxlength="120" placeholder="বইয়ের নাম, লেখক..." class="bb-filter-input-text">
                                            <svg class="bb-filter-input-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                            </svg>
                                        </div>
                                    </div>

                                    @if ($categories->isNotEmpty())
                                        <div class="bb-filter-group">
                                            <label for="mobile-offer-category" class="bb-filter-label">বিষয় ও ক্যাটাগরি</label>
                                            <select id="mobile-offer-category" name="category" class="bb-filter-select">
                                                <option value="">সকল বিষয় ও ক্যাটাগরি</option>
                                                @foreach ($categories as $cat)
                                                    <option value="{{ $cat->slug }}" @selected(($filters['category'] ?? '') === $cat->slug)>{{ $cat->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    @endif

                                    @if ($authors->isNotEmpty())
                                        <div class="bb-filter-group">
                                            <label for="mobile-offer-author" class="bb-filter-label">লেখক</label>
                                            <select id="mobile-offer-author" name="author" class="bb-filter-select">
                                                <option value="">সকল লেখক</option>
                                                @foreach ($authors as $auth)
                                                    <option value="{{ $auth->slug }}" @selected(($filters['author'] ?? '') === $auth->slug)>{{ $auth->name_bn ?: $auth->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    @endif

                                    @if ($publishers->isNotEmpty())
                                        <div class="bb-filter-group">
                                            <label for="mobile-offer-publisher" class="bb-filter-label">প্রকাশনী</label>
                                            <select id="mobile-offer-publisher" name="publisher" class="bb-filter-select">
                                                <option value="">সকল প্রকাশনী</option>
                                                @foreach ($publishers as $pub)
                                                    <option value="{{ $pub->id }}" @selected((string) ($filters['publisher'] ?? '') === (string) $pub->id)>{{ $pub->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    @endif

                                    <div class="bb-filter-group">
                                        <span class="bb-filter-label">মূল্য পরিসর</span>
                                        <div class="bb-price-range-grid">
                                            <div>
                                                <span class="bb-price-input-label">সর্বনিম্ন</span>
                                                <div class="bb-price-input-box">
                                                    <span class="bb-price-currency">৳</span>
                                                    <input type="number" name="min_price" min="0" step="1" value="{{ $filters['min_price'] ?? '' }}" placeholder="{{ (int) floor($priceBounds['min'] ?? 0) }}" class="bb-price-input">
                                                </div>
                                            </div>
                                            <div>
                                                <span class="bb-price-input-label">সর্বোচ্চ</span>
                                                <div class="bb-price-input-box">
                                                    <span class="bb-price-currency">৳</span>
                                                    <input type="number" name="max_price" min="0" step="1" value="{{ $filters['max_price'] ?? '' }}" placeholder="{{ (int) ceil($priceBounds['max'] ?? 0) }}" class="bb-price-input">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="bb-filter-group pt-1 border-t border-[#F4EFE4]">
                                        <label class="bb-filter-checkbox-label">
                                            <input type="checkbox" name="stock" value="in_stock" @checked(($filters['stock'] ?? '') === 'in_stock') class="bb-filter-checkbox">
                                            <span>শুধু স্টকে থাকা বই</span>
                                        </label>
                                    </div>

                                    <button type="submit" class="bb-filter-submit-btn mt-2">
                                        ফিল্টার প্রয়োগ করুন
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </section>

        <!-- Detailed Terms & Description Section (Placed cleanly below products) -->
        <section class="px-6 md:px-12 mt-10" id="offer-tabs-section">
            <div class="mx-auto max-w-[1250px]">
                <div class="bb-product-card" style="padding: 24px 32px;">
                    <div class="bb-product-tabs-nav" style="margin-bottom: 20px;">
                        @if(filled($offer->description))
                            <button type="button" class="bb-tab-btn active offer-tab-btn" data-target="tab-offer-desc" onclick="switchOfferTab('tab-offer-desc', this)">
                                অফারের বিবরণ
                            </button>
                        @endif
                        <button type="button" class="bb-tab-btn {{ empty($offer->description) ? 'active' : '' }} offer-tab-btn" data-target="tab-offer-terms" onclick="switchOfferTab('tab-offer-terms', this)">
                            শর্তাবলি ও নিয়মাবলি
                        </button>
                    </div>

                    @if(filled($offer->description))
                        <div id="tab-offer-desc" class="offer-tab-pane">
                            <div class="bb-readmore-wrapper">
                                <div class="bb-readmore-content" data-clamp-height="160" style="font-family: 'Hind Siliguri', sans-serif; font-size: 15px; line-height: 1.85; color: #372E24;">
                                    {!! nl2br(e((string) $offer->description)) !!}
                                    <div class="bb-readmore-fade"></div>
                                </div>
                                <button type="button" class="bb-readmore-btn" aria-expanded="false">
                                    <span>আরও দেখুন</span>
                                    <svg class="bb-readmore-chevron" width="12" height="12" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
                                </button>
                            </div>
                        </div>
                    @endif

                    <div id="tab-offer-terms" class="offer-tab-pane {{ filled($offer->description) ? 'hidden' : '' }}">
                        <div class="space-y-3 text-sm text-[#4A4033] leading-7 font-sans">
                            <p>• <strong>অফারের মেয়াদ:</strong> {{ $offerData->availabilityLabel() }}</p>
                            <p>• <strong>অর্ডার সীমা:</strong> এক অর্ডারে ন্যূনতম {{ $offer->minimum_quantity }} {{ $offerData->isCombo() ? 'সেট' : 'টি' }} প্রযোজ্য।</p>
                            @if($offer->minimum_subtotal !== null)
                                <p>• <strong>ন্যূনতম সাবটোটাল:</strong> {{ $offerData->currencyPrefix() }}{{ number_format((float) $offer->minimum_subtotal, 0) }}</p>
                            @endif
                            <p>• <strong>ডেলিভারি সুবিধা:</strong> ঢাকা ও সারাদেশের যেকোনো প্রান্তে হোম ডেলিভারি ও সুন্দরবন কুরিয়ার সুবিধা।</p>
                            <p>• <strong>রিটার্ন পলিসি:</strong> বইয়ে কোনো পৃষ্ঠার সমস্যা বা মুদ্রণ ত্রুটি থাকলে দ্রুততম সময়ে বিনামূল্যে রিপ্লেসমেন্ট দেওয়া হবে।</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <script>
    function updateComboQty(val) {
        val = Math.max(1, parseInt(val) || 1);
        const addBtn = document.getElementById('btn-combo-add-cart');
        const buyBtn = document.getElementById('btn-combo-buy-now');
        if (addBtn) addBtn.dataset.comboQuantity = val;
        if (buyBtn) buyBtn.dataset.comboQuantity = val;
    }

    function switchOfferTab(tabId, el) {
        document.querySelectorAll('.offer-tab-pane').forEach(p => p.classList.add('hidden'));
        document.querySelectorAll('.offer-tab-btn').forEach(b => b.classList.remove('active'));
        const target = document.getElementById(tabId);
        if (target) target.classList.remove('hidden');
        if (el) el.classList.add('active');
        if (typeof window.setupReadMore === 'function') {
            setTimeout(window.setupReadMore, 40);
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('[data-combo-buy-now]').forEach(function(btn) {
            btn.addEventListener('click', async function(e) {
                e.preventDefault();
                const offerId = this.dataset.comboBuyNow;
                const qty = Number(this.dataset.comboQuantity || 1);
                this.disabled = true;
                const originalHtml = this.innerHTML;
                this.innerHTML = '<span>⌛ লোড হচ্ছে...</span>';

                try {
                    if (window.BookishCartDrawer) {
                        await window.BookishCartDrawer.addCombo(offerId, qty, { open: false });
                        window.location.href = "{{ route('checkout.show') }}";
                    } else {
                        const triggerBtn = document.querySelector(`[data-combo-add="${offerId}"]`);
                        if (triggerBtn) {
                            triggerBtn.click();
                        }
                        setTimeout(function() {
                            window.location.href = "{{ route('checkout.show') }}";
                        }, 500);
                    }
                } catch (err) {
                    alert(err.message || 'অর্ডারে সমস্যা হয়েছে। অনুগ্রহ করে আবার চেষ্টা করুন।');
                    this.disabled = false;
                    this.innerHTML = originalHtml;
                }
            });
        });

        // Mobile Offer Filter Drawer & Sort Control
        const drawer = document.getElementById('mobile-offer-filter-drawer');
        const openBtn = document.getElementById('open-mobile-offer-filter-btn');
        const closeBtn = document.getElementById('close-mobile-offer-filter-btn');
        const backdrop = document.getElementById('mobile-offer-filter-backdrop');

        function openOfferDrawer() {
            if (!drawer) return;
            drawer.classList.remove('hidden');
            drawer.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';
        }
        function closeOfferDrawer() {
            if (!drawer) return;
            drawer.classList.add('hidden');
            drawer.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = '';
        }

        openBtn?.addEventListener('click', openOfferDrawer);
        closeBtn?.addEventListener('click', closeOfferDrawer);
        backdrop?.addEventListener('click', closeOfferDrawer);

        const mobileSortControl = document.getElementById('mobile-offer-sort-control');
        mobileSortControl?.addEventListener('change', function () {
            const url = new URL(window.location.href);
            url.searchParams.set('sort', this.value);
            url.searchParams.delete('page');
            window.location.href = url.toString();
        });
    });
    </script>
    @if ($offerData->isCombo() && $isInStock)
        <!-- Mobile Sticky Bottom Floating Action Bar -->
        <div class="bb-mobile-sticky-bar" aria-label="মোবাইল দ্রুত অর্ডার বার">
            <div class="bb-mobile-sticky-info">
                <span class="bb-mobile-sticky-title" title="{{ $offer->name }}">{{ $offer->name }}</span>
                <span class="bb-mobile-sticky-price">{{ $currentPrice }}</span>
            </div>
            <div class="bb-mobile-sticky-actions">
                <button type="button" class="bb-mobile-sticky-btn-cart" onclick="document.getElementById('btn-combo-add-cart')?.click()" aria-label="কম্বো কার্টে যোগ করুন">
                    <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    </svg>
                    <span>কার্ট</span>
                </button>
                <button type="button" class="bb-mobile-sticky-btn-buy" onclick="document.getElementById('btn-combo-buy-now')?.click()" aria-label="সরাসরি অর্ডার করুন">
                    <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                    <span>অর্ডার করুন</span>
                </button>
            </div>
        </div>
    @endif
</x-layouts.app>

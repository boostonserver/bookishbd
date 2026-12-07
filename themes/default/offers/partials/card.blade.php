@php
    /** @var \App\DTO\Offer\StorefrontOfferData $offerData */
    $offer = $offerData->offer;
    $images = $offerData->imageUrls(3);
    $placeholder = asset('images/fallback-book.webp');
    $currentPrice = $offerData->currentPrice();
    $originalPrice = $offerData->originalPrice();
    $savings = $offerData->savings();
    $offerUrl = $offerData->url();
@endphp

<article class="bb-book-card bb-combo-card group">
    <!-- 3:4 Aspect Ratio Cover Container -->
    <div class="bb-book-cover-wrap bb-combo-cover-wrap">
        <a href="{{ $offerUrl }}" class="bb-book-cover-link block w-full h-full">
            @if ($offerData->hasCustomImage())
                <img src="{{ image_thumb($offerData->customImageUrl(), 600, 870, 92, 'webp') }}"
                     alt="{{ $offer->name }}"
                     class="bb-book-cover-img bb-combo-cover-img"
                     loading="lazy"
                     decoding="async"
                     onerror="this.onerror=null;this.src='{{ $placeholder }}';">
            @elseif (count($images) >= 2)
                <div class="bb-combo-stack-wrap">
                    <img src="{{ image_thumb($images[1], 400, 580, 90, 'webp') }}" alt="" class="bb-combo-stack-img bb-stack-back-left" loading="lazy" decoding="async">
                    @if (isset($images[2]))
                        <img src="{{ image_thumb($images[2], 400, 580, 90, 'webp') }}" alt="" class="bb-combo-stack-img bb-stack-back-right" loading="lazy" decoding="async">
                    @endif
                    <img src="{{ image_thumb($images[0], 480, 696, 92, 'webp') }}" alt="{{ $offer->name }}" class="bb-combo-stack-img bb-stack-front" loading="lazy" decoding="async">
                </div>
            @else
                <img src="{{ image_thumb($images[0] ?? $placeholder, 600, 870, 92, 'webp') }}"
                     alt="{{ $offer->name }}"
                     class="bb-book-cover-img bb-combo-cover-img"
                     loading="lazy"
                     decoding="async"
                     onerror="this.onerror=null;this.src='{{ $placeholder }}';">
            @endif
        </a>

        <!-- Badges -->
        @if ($offerData->isCombo() && ! $offerData->isInStock())
            <span class="bb-book-badge" style="background: #4B5563; border-color: #6B7280; color: #FFFFFF;">স্টক শেষ</span>
        @else
            <span class="bb-book-badge bb-book-badge-red inline-flex items-center gap-1">
                @if ($offerData->isCombo())
                    <svg class="h-2.5 w-2.5 text-white inline-block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M8.5 14.5A2.5 2.5 0 0 0 11 12c0-1.38-.5-2-1-3-1.072-2.143-.224-4.054 2-6 .5 2.5 2 4.9 4 6.5 2 1.6 3 3.5 3 5.5a7 7 0 1 1-14 0c0-1.153.433-2.294 1-3a2.5 2.5 0 0 0 2.5 2.5z"/></svg>
                @else
                    <svg class="h-2.5 w-2.5 text-white inline-block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><circle cx="7" cy="7" r="1.5" fill="currentColor"/></svg>
                @endif
                <span>{{ $offerData->badge() ?: $offerData->kindLabel() }}</span>
            </span>
        @endif

        <!-- Combo Count Badge (Top-right pill) -->
        <span class="bb-combo-count-badge">
            {{ $offerData->productCountLabel() }}
        </span>

        <!-- Order / View Overlay on Hover -->
        <a href="{{ $offerUrl }}" class="bb-book-quick-look" title="{{ $offerData->isCombo() ? 'প্যাকেজটি দেখুন' : 'ক্যাম্পেইন দেখুন' }}">
            <span class="bb-book-quick-look-btn">
                <svg class="h-3.5 w-3.5 text-current inline-block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
                <span>{{ $offerData->isCombo() ? 'প্যাকেজটি দেখুন' : 'ক্যাম্পেইন দেখুন' }}</span>
            </span>
        </a>
    </div>

    <!-- Book Meta & Actions (Unified with regular cards!) -->
    <div class="bb-book-body">
        <h3 class="bb-book-title">
            <a href="{{ $offerUrl }}" title="{{ $offer->name }}">
                {{ $offer->name }}
            </a>
        </h3>

        <div class="bb-book-meta flex flex-wrap items-center gap-x-1 gap-y-0.5 leading-snug" style="height: auto !important; min-height: 20px !important; white-space: normal !important; overflow: visible !important; text-overflow: clip !important;">
            @if ($offerData->isCombo())
                <span class="text-[#8A6315] font-semibold">{{ $offerData->productCountLabel() }}</span>
                @if ($savings)
                    <span class="text-[#15803d] font-bold">• সাশ্রয় {{ $savings }}</span>
                @endif
            @else
                <span class="text-[#8A6315] font-semibold">{{ $offerData->isPublisher() ? 'প্রকাশনী অফার' : 'বিশেষ মূল্যছাড়' }}</span>
                @if ($savings)
                    <span class="text-[#15803d] font-bold">• সাশ্রয় {{ $savings }}</span>
                @endif
            @endif
        </div>

        <div class="bb-book-footer">
            <div class="bb-book-price-block">
                @if ($currentPrice)
                    @if (! $offerData->isCombo())
                        <span class="text-[11px] text-[#8A7A68] font-normal mr-0.5">শুরু</span>
                    @endif
                    <span class="bb-book-price">{{ $currentPrice }}</span>
                    @if ($originalPrice)
                        <span class="bb-book-compare-price">{{ $originalPrice }}</span>
                    @endif
                @else
                    <span class="bb-book-price" style="font-size: 13px;">অফার সুবিধা</span>
                @endif
            </div>

            @if ($offerData->isCombo())
                @if ($offerData->isInStock())
                    <button type="button"
                            data-combo-add="{{ $offer->id }}"
                            data-combo-quantity="1"
                            class="bb-book-cart-btn cursor-pointer"
                            aria-label="{{ $offer->name }} ব্যাগে নিন">
                        <span class="bb-cart-btn-icon flex items-center justify-center">
                            <svg class="h-3 w-3 text-current inline-block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/>
                                <line x1="3" y1="6" x2="21" y2="6"/>
                                <path d="M16 10a4 4 0 0 1-8 0"/>
                            </svg>
                        </span>
                        <span class="bb-cart-btn-text">ব্যাগে নিন</span>
                    </button>
                @else
                    <a href="{{ $offerUrl }}"
                       class="bb-book-cart-btn opacity-60"
                       title="স্টক শেষ — বিস্তারিত দেখুন">
                        <span class="bb-cart-btn-text">স্টক শেষ</span>
                    </a>
                @endif
            @else
                <a href="{{ $offerUrl }}"
                   class="bb-book-cart-btn"
                   title="ক্যাম্পেইনের বইগুলো দেখুন">
                    <span class="bb-cart-btn-text">দেখুন →</span>
                </a>
            @endif
        </div>
    </div>
</article>

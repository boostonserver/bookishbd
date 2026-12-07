@php
    if (is_string($product) && filled($product)) {
        $product = \App\Models\Product::query()
            ->with(['primaryImage', 'categories:id,name,slug', 'authors:id,name,name_bn,slug', 'translators:id,name,name_bn,slug', 'editors:id,name,name_bn,slug', 'preOrderConfiguration'])
            ->where('slug', $product)
            ->orWhere('id', $product)
            ->first();
    }

    if (! ($product instanceof \App\Models\Product)) {
        return;
    }

    $quote = $quote ?? app(\App\Services\Offer\OfferPricingService::class)->quoteProduct($product);
    $offer = $offer ?? null;
    $cardImage = $product->primaryImage;
    $rawPath = $cardImage?->path ?: ($cardImage?->url ?: null);
    $cardImageUrl = $rawPath
        ? image_thumb($rawPath, 320, 426, 78, 'webp')
        : asset('images/fallback-book.webp');
    $cardIsPreOrder = (bool) $product->is_pre_order;
    $cardPreOrderConfig = $cardIsPreOrder ? $product->preOrderConfiguration : null;
    $cardPreOrderAccepting = $cardIsPreOrder
        && $cardPreOrderConfig !== null
        && app(\App\Services\PreOrder\PreOrderService::class)->acceptsOrders($cardPreOrderConfig);
    $cardInStock = $cardIsPreOrder
        ? $cardPreOrderAccepting
        : (! $product->track_inventory || $product->stock_quantity > 0 || $product->allow_backorder);
    $cardCurrency = strtoupper((string) $product->currency);
    $cardPrefix = $cardCurrency === 'BDT' ? '৳ ' : $cardCurrency.' ';
    $hasOfferQuote = $quote instanceof \App\DTO\Offer\ProductOfferQuote && $quote->hasDiscount();
    $hasCatalogSale = ! $hasOfferQuote
        && $product->compare_at_price
        && $product->compare_at_price > $product->price;
    $cardBestseller = $cardBestseller ?? app(\App\Services\Product\BestsellerService::class)->getProductBestsellerRank(
        $product,
        isset($category['id']) ? (int) $category['id'] : (isset($category->id) ? (int) $category->id : null)
    );
@endphp

<article class="bb-book-card group">
    <!-- 3:4 Aspect Ratio Cover Container -->
    <div class="bb-book-cover-wrap">
        <a href="{{ route('products.show', $product->slug) }}" class="bb-book-cover-link">
            <img
                src="{{ $cardImageUrl }}"
                srcset="{{ $rawPath ? image_thumb($rawPath, 200, 267, 75, 'webp') : asset('images/fallback-book.webp') }} 200w, {{ $cardImageUrl }} 320w"
                sizes="(max-width: 640px) 45vw, 220px"
                alt="{{ $cardImage?->alt_text ?: $product->name }}"
                class="bb-book-cover-img"
                loading="lazy"
                decoding="async"
                onerror="this.onerror=null;this.src='{{ asset('images/fallback-book.webp') }}';"
                width="220"
                height="293">
        </a>

        <!-- Floating Wishlist Heart Button -->
        <button type="button"
                class="bb-card-wishlist-btn js-wishlist-toggle"
                data-product-id="{{ $product->id }}"
                data-wishlist-url="{{ route('wishlist.toggle', $product) }}"
                title="পছন্দ তালিকায় রাখুন"
                aria-label="পছন্দ তালিকায় রাখুন">
            <svg class="bb-heart-icon" width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
            </svg>
        </button>

        <!-- Badges -->
        @if ($cardIsPreOrder)
            <span class="bb-badge-preorder inline-flex items-center gap-1">
                <svg class="h-2.5 w-2.5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
                <span>প্রি-অর্ডার</span>
            </span>
        @elseif (! $cardInStock)
            <span class="bb-book-badge" style="background: #4B5563; border-color: #6B7280; color: #FFFFFF;">স্টক শেষ</span>
        @elseif ($hasOfferQuote)
            @php
                $offerBadge = $quote->offer->badge_text;
                if (! $offerBadge) {
                    $offerBadge = match ($quote->offer->discount_method?->value ?? $quote->offer->discount_method) {
                        'percentage' => ((float)$quote->offer->discount_value == (int)$quote->offer->discount_value ? (int)$quote->offer->discount_value : number_format((float)$quote->offer->discount_value, 1)) . '% ছাড়',
                        'fixed_amount' => '৳' . number_format((float)$quote->offer->discount_value, 0) . ' ছাড়',
                        default => $quote->offer->name ?? 'অফার',
                    };
                }
            @endphp
            <span class="bb-book-badge bb-book-badge-red inline-flex items-center gap-1">
                <svg class="h-2.5 w-2.5 text-white inline-block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M8.5 14.5A2.5 2.5 0 0 0 11 12c0-1.38-.5-2-1-3-1.072-2.143-.224-4.054 2-6 .5 2.5 2 4.9 4 6.5 2 1.6 3 3.5 3 5.5a7 7 0 1 1-14 0c0-1.153.433-2.294 1-3a2.5 2.5 0 0 0 2.5 2.5z"/></svg>
                <span>{{ ltrim(trim((string)$offerBadge), '🔥 ') }}</span>
            </span>
        @elseif ($cardBestseller)
            <span class="bb-book-badge" style="background: linear-gradient(135deg, #D33E1A 0%, #C03210 100%); border-color: #B93414; color: #FFFFFF;">#{{ $cardBestseller['rank_bn'] }} বেস্টসেলার</span>
        @elseif ($hasCatalogSale)
            <span class="bb-book-badge bb-book-badge-red">-{{ round((($product->compare_at_price - $product->price) / $product->compare_at_price) * 100) }}%</span>
        @elseif ($product->is_featured)
            <span class="bb-book-badge inline-flex items-center gap-1" style="background: #181512; border-color: #C9A84C; color: #FAF5EA;">
                <svg class="h-2.5 w-2.5 text-[#E8C96A] fill-current" viewBox="0 0 24 24"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                <span>ফিচার্ড</span>
            </span>
        @endif

        @if (in_array($product->print_type, ['original', 'print_on_demand'], true))
            @php
                $isOriginalPrint = $product->print_type === 'original';
            @endphp
            <span style="position: absolute; bottom: 8px; left: 8px; z-index: 12; display: inline-flex; align-items: center; gap: 4px; padding: 3px 8px; border-radius: 999px; font-size: 10px; font-weight: 600; line-height: 1.2; letter-spacing: 0.02em; pointer-events: none; {{ $isOriginalPrint ? 'background: #181512; color: #E8C96A; border: 1px solid rgba(201, 168, 76, 0.7);' : 'background: #1E293B; color: #F8FAFC; border: 1px solid rgba(148, 163, 184, 0.45);' }}">
                <span>{{ $isOriginalPrint ? 'Original' : 'Print on Demand' }}</span>
            </span>
        @endif

        <!-- Order Overlay on Hover -->
        <a href="{{ route('products.show', $product->slug) }}" class="bb-book-quick-look" title="{{ $cardIsPreOrder ? 'প্রি-অর্ডার করুন' : 'অর্ডার করুন' }}">
            <span class="bb-book-quick-look-btn">
                <svg class="h-3.5 w-3.5 text-current inline-block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
                <span>{{ $cardIsPreOrder ? 'প্রি-অর্ডার করুন' : 'অর্ডার করুন' }}</span>
            </span>
        </a>
    </div>

    <!-- Book Meta & Actions -->
    <div class="bb-book-body">
        <h3 class="bb-book-title">
            <a href="{{ route('products.show', $product->slug) }}" title="{{ $product->name }}">
                {{ $product->name }}
            </a>
        </h3>

        <div class="bb-book-meta truncate">
            @php
                $cardAuthor = $product->authors->first();
                $cardTranslator = $product->translators->first();
                $cardEditor = $product->editors->first();
            @endphp
            @if ($cardAuthor)
                <span>{{ $cardAuthor->name_bn ?: $cardAuthor->name }}</span>
            @elseif ($cardTranslator)
                <span class="text-[#8A6315]">অনুবাদক: {{ $cardTranslator->name_bn ?: $cardTranslator->name }}</span>
            @elseif ($cardEditor)
                <span class="text-[#15803D]">সম্পাদক: {{ $cardEditor->name_bn ?: $cardEditor->name }}</span>
            @else
                <span>{{ optional($product->categories->first())->name ?? 'Granthobazar' }}</span>
            @endif
        </div>

        @if (($product->rating_count ?? 0) > 0 && ($product->rating_average ?? 0) > 0)
            <div class="flex items-center gap-1 mt-1 text-[11px] font-bold text-[#8C6314]" title="{{ number_format((float)$product->rating_average, 1) }} স্টার রেটিং ({{ $product->rating_count }} টি রিভিউ)">
                <span class="text-[#E5A812]" aria-hidden="true">★</span>
                <span>{{ to_bn_number(number_format((float) $product->rating_average, 1)) }}</span>
                <span class="text-gray-400 font-normal text-[10px]">({{ to_bn_number($product->rating_count) }})</span>
            </div>
        @endif

        <div class="bb-book-footer">
            <div class="bb-book-price-block">
                @if ($hasOfferQuote)
                    <span class="bb-book-price">
                        {{ $quote->currencyPrefix() }}{{ number_format((float) $quote->finalUnitPrice(), 0) }}
                    </span>
                    <span class="bb-book-compare-price">
                        {{ $quote->currencyPrefix() }}{{ number_format((float) $quote->originalUnitPrice(), 0) }}
                    </span>
                @else
                    <span class="bb-book-price">
                        {{ $cardPrefix }}{{ number_format((float) $product->price, 0) }}
                    </span>

                    @if ($hasCatalogSale)
                        <span class="bb-book-compare-price">
                            {{ $cardPrefix }}{{ number_format((float) $product->compare_at_price, 0) }}
                        </span>
                    @endif
                @endif
            </div>

            @if ($cardIsPreOrder)
                <a href="{{ route('products.show', $product->slug) }}"
                   class="bb-preorder-btn-card"
                   title="{{ $cardPreOrderAccepting ? 'প্রি-অর্ডার করুন' : 'বিস্তারিত দেখুন' }}">
                    <span>{{ $cardPreOrderAccepting ? 'প্রি-অর্ডার' : 'প্রি-অর্ডার বন্ধ' }}</span>
                    <span style="font-size: 10px;">→</span>
                </a>
            @elseif ($cardInStock)
                <button type="button"
                        data-cart-add="{{ $product->id }}"
                        data-cart-quantity="1"
                        class="bb-book-cart-btn cursor-pointer"
                        aria-label="{{ $product->name }} ব্যাগে নিন">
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
                <a href="{{ route('products.show', $product->slug) }}"
                    class="bb-book-cart-btn opacity-60"
                    title="স্টক শেষ — বিস্তারিত দেখুন">
                    <span class="bb-cart-btn-text">স্টক শেষ</span>
                </a>
            @endif
        </div>
    </div>
</article>

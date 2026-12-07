@php
    $quote = $quote ?? null;
    $offer = $offer ?? null;
    $cardImage = $product->primaryImage;
    $cardImageUrl = $cardImage?->url
        ?? ($cardImage?->path
            ? \Illuminate\Support\Facades\Storage::disk($cardImage->disk ?? config('catalog.media_disk', 'public'))->url($cardImage->path)
            : asset('images/fallback-book.webp'));
    $cardPreOrder = $product->relationLoaded('preOrderConfiguration')
        && $product->preOrderConfiguration !== null
        && $product->preOrderConfiguration->status !== \App\Enums\PreOrderStatus::Ended;
    $cardInStock = $cardPreOrder
        || ! $product->track_inventory
        || $product->stock_quantity > 0
        || $product->allow_backorder;
    $cardCurrency = strtoupper((string) $product->currency);
    $cardPrefix = $cardCurrency === 'BDT' ? '৳ ' : $cardCurrency.' ';
    $hasOfferQuote = $quote instanceof \App\Data\Offer\ProductOfferQuote && $quote->hasDiscount();
    $hasCatalogSale = ! $hasOfferQuote
        && $product->compare_at_price
        && $product->compare_at_price > $product->price;
    $cardBestseller = $cardBestseller ?? app(\App\Services\Product\BestsellerService::class)->getProductBestsellerRank($product);
@endphp

<article class="group flex h-full flex-col justify-between rounded-2xl border-2 border-gold bg-white p-4 shadow-xs transition duration-300 hover:-translate-y-1 hover:shadow-lg">
    <a href="{{ route('products.show', $product->slug) }}" class="space-y-3 focus:outline-none focus:ring-2 focus:ring-gold focus:ring-offset-2">
        <div class="relative aspect-[2/3] overflow-hidden rounded-xl border border-gold/60 bg-gray-100">
            <img
                src="{{ $cardImageUrl }}"
                alt="{{ $cardImage?->alt_text ?: $product->name }}"
                class="h-full w-full object-contain transition duration-300 group-hover:scale-105"
                loading="lazy"
                onerror="this.onerror=null;this.src='{{ asset('images/fallback-book.webp') }}';"
                width="320"
                height="480">

            @if ($cardPreOrder)
                <span class="absolute left-2 top-2 rounded-full bg-emerald-700 px-2.5 py-1 text-[9px] font-extrabold text-white shadow-sm">
                    PRE-ORDER
                </span>
            @elseif (! $cardInStock)
                <span class="absolute left-2 top-2 rounded-full bg-red-600 px-2.5 py-1 text-[9px] font-extrabold text-white shadow-sm">
                    স্টক শেষ
                </span>
            @elseif ($hasOfferQuote)
                <span class="absolute left-2 top-2 max-w-[85%] truncate rounded-full bg-gradient-to-r from-amber-600 to-gold px-2.5 py-1 text-[9px] font-extrabold text-white shadow-sm">
                    {{ $quote->offer->badge_text ?: $quote->offer->name }}
                </span>
            @elseif ($cardBestseller)
                <span class="absolute left-2 top-2 rounded-full bg-gradient-to-r from-red-600 to-amber-600 px-2.5 py-1 text-[9px] font-extrabold text-white shadow-sm">
                    #{{ $cardBestseller['rank_bn'] }} বেস্টসেলার
                </span>
            @elseif ($hasCatalogSale)
                <span class="absolute left-2 top-2 rounded-full bg-amber-600 px-2.5 py-1 text-[9px] font-extrabold text-white shadow-sm">
                    অফার
                </span>
            @endif
        </div>

        <div class="min-w-0">
            <h3 class="line-clamp-2 min-h-10 text-xs font-bold leading-5 text-textBrown transition group-hover:text-gold md:text-sm">
                {{ $product->name }}
            </h3>
            <p class="mt-1 truncate text-[10px] text-gray-500">
                {{ optional($product->categories->first())->name ?? 'Granthobazar' }}
            </p>
        </div>
    </a>

    <div class="mt-4 border-t border-gold/30 pt-3">
        <div class="flex items-end justify-between gap-2">
            <div>
                @if ($hasOfferQuote)
                    <span class="block font-mono text-xs font-extrabold text-gold">
                        {{ $quote->currencyPrefix() }}{{ number_format((float) $quote->finalUnitPrice(), $quote->decimals) }}
                    </span>
                    <span class="block font-mono text-[9px] text-gray-400 line-through">
                        {{ $quote->currencyPrefix() }}{{ number_format((float) $quote->originalUnitPrice(), $quote->decimals) }}
                    </span>
                @else
                    <span class="block font-mono text-xs font-extrabold text-gold">
                        {{ $cardPrefix }}{{ number_format((float) $product->price, 0) }}
                    </span>

                    @if ($hasCatalogSale)
                        <span class="block font-mono text-[9px] text-gray-400 line-through">
                            {{ $cardPrefix }}{{ number_format((float) $product->compare_at_price, 0) }}
                        </span>
                    @endif
                @endif
            </div>

            <a
                href="{{ route('products.show', $product->slug) }}"
                class="rounded-lg bg-gradient-to-r from-gold to-[#E8C96A] px-3 py-2 text-[10px] font-extrabold text-[#12100E] shadow-xs transition hover:brightness-105">
                বিস্তারিত
            </a>
        </div>

        @if ($hasOfferQuote && $quote->quantity > 1)
            <p class="mt-2 text-[9px] font-bold text-amber-700">
                ন্যূনতম {{ $quote->quantity }}টি নিলে মোট {{ $quote->currencyPrefix() }}{{ number_format((float) $quote->finalTotal(), $quote->decimals) }}
            </p>
        @endif
    </div>
</article>

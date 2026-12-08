@php
    $metadata = $product->getAttribute('metadata');
    $metadata = is_array($metadata) ? $metadata : [];

    $metaValue = static function (array $keys, mixed $default = null) use ($metadata): mixed {
        foreach ($keys as $key) {
            $value = data_get($metadata, $key);

            if (filled($value) && (is_scalar($value) || $value instanceof \Stringable)) {
                return (string) $value;
            }
        }

        return $default;
    };

    $imageUrl = static function ($image): string {
        if (filled($image?->url)) {
            return (string) $image->url;
        }

        if (filled($image?->path)) {
            return \Illuminate\Support\Facades\Storage::disk(
                $image->disk ?? config('catalog.media_disk', 'public'),
            )->url($image->path);
        }

        return asset('images/fallback-book.webp');
    };

    $galleryImages = $product->images->sortBy([['is_primary', 'desc'], ['sort_order', 'asc'], ['id', 'asc']])->values();

    if ($galleryImages->isEmpty() && $product->primaryImage) {
        $galleryImages = collect([$product->primaryImage]);
    }

    $primaryImage = $galleryImages->first() ?? $product->primaryImage;
    $primaryImageUrl = $imageUrl($primaryImage);
    $assignedCategories = $product->categories;
    $leafCategory = $assignedCategories->first(function ($cat) use ($assignedCategories) {
        return !$assignedCategories->contains('parent_id', $cat->id);
    }) ?? $assignedCategories->first();

    $breadcrumbCategories = collect();
    $currentCategory = $leafCategory;

    while ($currentCategory) {
        $isGenericRoot = empty($currentCategory->parent_id) && in_array(strtolower((string) $currentCategory->slug), ['book', 'books', 'boi']);
        if (!$isGenericRoot) {
            $breadcrumbCategories->prepend($currentCategory);
        }
        $currentCategory = $currentCategory->parent ?? ($currentCategory->parent_id ? \App\Models\Category::find($currentCategory->parent_id) : null);
    }

    $primaryCategory = $breadcrumbCategories->last() ?? $assignedCategories->first();

    $currency = strtoupper((string) $product->currency);
    $currencyPrefix = $currency === 'BDT' ? '৳ ' : $currency . ' ';
    $preOrder = $product->preOrderConfiguration;
    $isPreOrder = (bool) $product->is_pre_order;
    $isInStock = $isPreOrder || !$product->track_inventory || $product->stock_quantity > 0 || $product->allow_backorder;
    $isLowStock =
        $product->track_inventory &&
        !$product->allow_backorder &&
        $product->stock_quantity > 0 &&
        $product->stock_quantity <= max(1, (int) ($product->low_stock_threshold ?? 5));

    $offerQuote = $offerQuote ?? app(\App\Services\Offer\OfferPricingService::class)->quoteProduct($product);
    $hasOfferQuote = $offerQuote instanceof \App\DTO\Offer\ProductOfferQuote && $offerQuote->hasDiscount();

    if ($hasOfferQuote) {
        $displayPrice = (float) $offerQuote->finalUnitPrice();
        $comparePrice = (float) $offerQuote->originalUnitPrice();
        $hasDiscount = true;
        $savingsAmount = max(0, $comparePrice - $displayPrice);
        $discountPercentage = $comparePrice > 0 ? (int) round((1 - ($displayPrice / $comparePrice)) * 100) : 0;
        $activeOffer = $offerQuote->offer;
        $offerBadgeText = $activeOffer->badge_text ?: match ($activeOffer->discount_method?->value ?? $activeOffer->discount_method) {
            'percentage' => ((float)$activeOffer->discount_value == (int)$activeOffer->discount_value ? (int)$activeOffer->discount_value : number_format((float)$activeOffer->discount_value, 1)) . '% ছাড়',
            'fixed_amount' => '৳' . number_format((float)$activeOffer->discount_value, 0) . ' ছাড়',
            default => $activeOffer->name ?? 'অফার',
        };
    } else {
        $displayPrice = (float) $product->price;
        $comparePrice = $product->compare_at_price ? (float) $product->compare_at_price : null;
        $hasDiscount = $comparePrice && $comparePrice > $displayPrice;
        $savingsAmount = $hasDiscount ? $comparePrice - $displayPrice : 0;
        $discountPercentage = $hasDiscount && $comparePrice > 0
            ? (int) round((1 - ($displayPrice / $comparePrice)) * 100)
            : 0;
        $activeOffer = null;
        $offerBadgeText = null;
    }

    $author = $metaValue(['author_name', 'author.name', 'author']);
    $publisher = $metaValue(['publisher_name', 'publisher.name', 'publisher']);
    $isbn = $product->isbn ?: $metaValue(['isbn', 'book.isbn']);
    $pageCount = $product->number_of_pages ?: $metaValue(['page_count', 'pages', 'book.pages']);
    $binding = $product->binding ?: $metaValue(['binding', 'book.binding']);
    $language = $product->language ?: $metaValue(['language', 'book.language'], 'বাংলা');
    $edition = $product->edition ?: $metaValue(['edition', 'book.edition']);
    $country = $product->country ?: $metaValue(['country', 'book.country'], 'বাংলাদেশ');
    $notice = $product->notice ?: $metaValue(['notice', 'book.notice']);
    $publishedYear = $metaValue(
        ['published_year', 'publication_year', 'book.published_year'],
        $product->published_at?->format('Y'),
    );
    $dimensions = $metaValue(['dimensions', 'book.dimensions']);
    $samplePdfUrl = $product->sample_pdf_url ?: $metaValue(['sample_pdf_url', 'sample_pdf', 'book.sample_pdf_url']);

    if (filled($samplePdfUrl)) {
        $samplePdfUrl = (string) $samplePdfUrl;

        if (!\Illuminate\Support\Str::startsWith($samplePdfUrl, ['https://', 'http://', '/'])) {
            $samplePdfUrl = null;
        }
    }
    // Dynamic Customer Reviews Computation
    $approvedReviewsQuery = $product->approvedReviews()->with('customer');
    $reviewsCount = (clone $approvedReviewsQuery)->count();
    $reviewsAverage = $reviewsCount > 0 ? round((float) (clone $approvedReviewsQuery)->avg('rating'), 2) : 0;
    $starCounts = [
        5 => (clone $approvedReviewsQuery)->where('rating', 5)->count(),
        4 => (clone $approvedReviewsQuery)->where('rating', 4)->count(),
        3 => (clone $approvedReviewsQuery)->where('rating', 3)->count(),
        2 => (clone $approvedReviewsQuery)->where('rating', 2)->count(),
        1 => (clone $approvedReviewsQuery)->where('rating', 1)->count(),
    ];
    $approvedReviews = $approvedReviewsQuery->paginate(10, ['*'], 'reviews_page')->withQueryString();

    $ratingAverage = $reviewsCount > 0 ? $reviewsAverage : $metaValue(['rating_average', 'rating.average']);
    $ratingCount = $reviewsCount > 0 ? $reviewsCount : (int) $metaValue(['rating_count', 'rating.count'], 0);

    $bestsellerService = app(\App\Services\Product\BestsellerService::class);
    $bestsellerData = $bestsellerService->getProductBestsellerRank($product);

    $stockText = match (true) {
        $isPreOrder => 'প্রি-অর্ডার চলছে',
        !$isInStock => 'স্টক শেষ',
        $product->allow_backorder && (int) $product->stock_quantity <= 0 => 'ব্যাকঅর্ডার গ্রহণ করা হচ্ছে',
        !$product->track_inventory => 'স্টকে আছে',
        default => (int) $product->stock_quantity . 'টি স্টকে আছে',
    };

    $specifications = array_filter(
        [
            'পণ্যের ধরন' => ucfirst($product->type->value ?? (string) $product->type),
            'ক্যাটাগরি' => $product->categories->pluck('name')->join(', '),
            'লেখক' => $author,
            'প্রকাশনী' => $publisher,
            'ISBN' => $isbn,
            'পৃষ্ঠা সংখ্যা' => $pageCount ? $pageCount . ' পৃষ্ঠা' : null,
            'বাঁধাই' => $binding,
            'ভাষা' => $language,
            'সংস্করণ' => $edition,
            'প্রকাশকাল' => $publishedYear,
            'মাত্রা' => $dimensions,
            'ওজন' => $product->weight_grams ? $product->weight_grams . ' গ্রাম' : null,
            'স্টক' => $stockText,
        ],
        static fn(mixed $value): bool => filled($value),
    );

    $pageUrl = route('products.show', $product->slug);
    $shareText = urlencode($product->name);
    $shareUrl = urlencode($pageUrl);
    $metaDescription =
        $product->meta_description ?:
        $product->short_description ?:
        \Illuminate\Support\Str::limit(strip_tags((string) $product->description), 155);

    $structuredData = [
        '@context' => 'https://schema.org',
        '@type' => 'Product',
        'name' => $product->name . ($binding && !str_contains($product->name, $binding) ? " ({$binding})" : ''),
        'description' => strip_tags((string) ($product->short_description ?: $product->description)),
        'sku' => $product->sku,
        'url' => $pageUrl,
        'image' => $galleryImages->map(fn($image) => $imageUrl($image))->values()->all(),
        'category' => $product->categories->pluck('name')->join(', '),
        'offers' => [
            '@type' => 'Offer',
            'priceCurrency' => $currency,
            'price' => number_format($displayPrice, 0, '.', ''),
            'availability' => $isPreOrder ? 'https://schema.org/PreOrder' : ($isInStock ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock'),
            'url' => $pageUrl,
        ],
    ];

    if ($ratingAverage && $ratingCount > 0) {
        $structuredData['aggregateRating'] = [
            '@type' => 'AggregateRating',
            'ratingValue' => (float) $ratingAverage,
            'reviewCount' => $ratingCount,
        ];
    }
@endphp

<x-layouts.app :product="$product">
    <main class="bb-product-container">
        <!-- Breadcrumb Navigation -->
        <nav class="bb-product-breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('index') }}">হোম</a>
            <span aria-hidden="true">&gt;</span>
            <a href="{{ route('categories.index') }}">বইয়ের বিষয়</a>

            @foreach ($breadcrumbCategories as $crumbCategory)
                <span aria-hidden="true">&gt;</span>
                <a href="{{ route('categories.show', ['category' => $crumbCategory->slug]) }}">
                    {{ $crumbCategory->name }}
                </a>
            @endforeach

            <span aria-hidden="true">&gt;</span>
            <span style="font-weight: 700; color: #181512;" aria-current="page">
                {{ $product->name }}@if($binding && !str_contains($product->name, $binding)) ({{ $binding }})@endif
            </span>
        </nav>

        <!-- Main Product Card -->
        <article class="bb-product-card">
            <div class="bb-product-grid">
                <!-- Left: Book Visuals & Preview -->
                <section class="bb-product-visuals" aria-label="পণ্যের ছবি">
                    @php
                        $hasPrintBadge = in_array($product->print_type, ['original', 'print_on_demand'], true);
                    @endphp
                    <div class="bb-product-cover-wrap" style="flex-direction: column !important;{{ $hasPrintBadge ? ' padding-bottom: 14px !important;' : '' }}">
                        <img id="product-main-image" src="{{ $primaryImageUrl }}"
                            alt="{{ $primaryImage?->alt_text ?: $product->name }}" class="bb-product-main-img {{ filled($samplePdfUrl) ? 'js-open-look-inside' : '' }}"
                            style="margin: 0 auto !important; display: block !important; {{ filled($samplePdfUrl) ? 'cursor: pointer;' : '' }}"
                            loading="eager" fetchpriority="high"
                            onerror="this.onerror=null;this.src='{{ asset('images/fallback-book.webp') }}';">

                        @if ($hasPrintBadge)
                            @php
                                $isOriginalPrint = $product->print_type === 'original';
                            @endphp
                            <div style="display: flex; justify-content: center; align-items: center; margin-top: 12px;">
                                @if ($isOriginalPrint)
                                    <img src="{{ asset('images/original-print-badge.png') }}?v=2"
                                         alt="Original Print"
                                         style="height: 38px; width: auto; max-width: 100%; object-fit: contain; display: block;">
                                @else
                                    <span style="display: inline-flex; align-items: center; gap: 6px; font-size: 13px; font-weight: 600; color: #334155;">
                                        <span style="display: inline-flex; align-items: center; justify-content: center; width: 22px; height: 22px; border-radius: 50%; background: #475569; color: #FFFFFF;">
                                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <polyline points="6 9 6 2 18 2 18 9"/>
                                                <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/>
                                                <rect x="6" y="14" width="12" height="8"/>
                                            </svg>
                                        </span>
                                        <span>Print on Demand</span>
                                    </span>
                                @endif
                            </div>
                        @endif

                        @if ($hasOfferQuote)
                            <span class="bb-product-discount-badge inline-flex items-center gap-1" style="background: #DC2626;">
                                <svg class="h-3 w-3 text-white inline-block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M8.5 14.5A2.5 2.5 0 0 0 11 12c0-1.38-.5-2-1-3-1.072-2.143-.224-4.054 2-6 .5 2.5 2 4.9 4 6.5 2 1.6 3 3.5 3 5.5a7 7 0 1 1-14 0c0-1.153.433-2.294 1-3a2.5 2.5 0 0 0 2.5 2.5z"/></svg>
                                <span>{{ $offerBadgeText }}</span>
                            </span>
                        @elseif ($hasDiscount)
                            <span class="bb-product-discount-badge">
                                -{{ $discountPercentage }}% ছাড়
                            </span>
                        @endif

                        @if (filled($samplePdfUrl))
                            <button type="button" class="bb-look-inside-badge js-open-look-inside" aria-label="বইটি একটু পড়ে দেখুন">
                                <span>একটু পড়ে দেখুন</span>
                                <span class="bb-look-inside-arrow">↓</span>
                            </button>
                        @endif
                    </div>

                    @if ($galleryImages->count() > 1)
                        <div class="bb-product-thumbnails" aria-label="পণ্যের অন্যান্য ছবি">
                            @foreach ($galleryImages as $image)
                                @php
                                    $thumbnailUrl = $imageUrl($image);
                                @endphp
                                <button type="button"
                                    class="bb-product-thumb-btn {{ $loop->first ? 'active' : '' }}"
                                    data-image-src="{{ $thumbnailUrl }}"
                                    data-image-alt="{{ $image->alt_text ?: $product->name }}"
                                    onclick="const m = document.getElementById('product-main-image'); if(m){ m.src='{{ $thumbnailUrl }}'; m.alt='{{ addslashes($image->alt_text ?: $product->name) }}'; document.querySelectorAll('.bb-product-thumb-btn').forEach(b => { b.classList.remove('active'); b.setAttribute('aria-pressed', 'false'); }); this.classList.add('active'); this.setAttribute('aria-pressed', 'true'); }"
                                    aria-label="ছবি {{ $loop->iteration }} দেখুন"
                                    aria-pressed="{{ $loop->first ? 'true' : 'false' }}">
                                    <img src="{{ $thumbnailUrl }}" alt="" style="width: 100%; height: 100%; object-fit: cover; border-radius: 6px;" loading="lazy">
                                </button>
                            @endforeach
                        </div>
                    @endif

                    @php
                        $isInCustomerWishlist ??= auth('customer')->check()
                            && auth('customer')->user()->wishlistProducts()->where('product_id', $product->id)->exists();
                    @endphp

                    {{-- Rokomari-Style Left-Column Wishlist Action --}}
                    <button type="button"
                            class="bb-secondary-btn js-wishlist-toggle {{ $isInCustomerWishlist ? 'in-wishlist' : '' }}"
                            data-product-id="{{ $product->id }}"
                            data-wishlist-url="{{ route('wishlist.toggle', $product) }}"
                            style="width: 100%; margin-top: 12px; margin-bottom: 10px; justify-content: center; border-radius: 8px; padding: 10px 14px; font-size: 14px; font-weight: 500;"
                            title="{{ $isInCustomerWishlist ? 'পছন্দ তালিকা থেকে সরান' : 'পছন্দ তালিকায় রাখুন' }}"
                            aria-label="{{ $isInCustomerWishlist ? 'পছন্দ তালিকা থেকে সরান' : 'পছন্দ তালিকায় রাখুন' }}">
                        <svg class="bb-heart-icon" width="17" height="17" fill="{{ $isInCustomerWishlist ? '#DC2626' : 'none' }}" stroke="{{ $isInCustomerWishlist ? '#DC2626' : 'currentColor' }}" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                        </svg>
                        <span class="js-wishlist-label">{{ $isInCustomerWishlist ? 'উইশলিস্টে যুক্ত' : 'পছন্দের তালিকায় রাখুন' }}</span>
                    </button>

                    @if (filled($samplePdfUrl))
                        <button type="button" class="bb-read-sample-btn js-open-look-inside" aria-label="বইয়ের নমুনা পাতা পড়ুন">
                            <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                            </svg>
                            <span>একটু পড়ে দেখুন</span>
                        </button>
                    @endif
                </section>

                <!-- Right: Book Info, Pricing & Purchase Suite -->
                <section class="bb-product-info">
                    <!-- Category & Stock Badges -->
                    <div class="bb-product-tag-row">
                        @foreach ($product->categories as $category)
                            <a href="{{ route('categories.show', ['category' => $category->slug]) }}" class="bb-prod-category-pill">
                                {{ $category->name }}
                            </a>
                        @endforeach

                        @if ($isPreOrder)
                            <span class="bb-prod-stock-pill pre-order inline-flex items-center gap-1">
                                <svg class="h-3 w-3 text-[#92400E] shrink-0 inline-block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
                                <span>{{ $stockText }}</span>
                            </span>
                        @elseif ($isInStock)
                            <span class="bb-prod-stock-pill inline-flex items-center gap-1">
                                <svg class="h-3 w-3 text-emerald-600 inline-block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="20 6 9 17 4 12"></polyline>
                                </svg>
                                <span>{{ $stockText }}</span>
                            </span>
                        @else
                            <span class="bb-prod-stock-pill out-of-stock">
                                {{ $stockText }}
                            </span>
                        @endif

                        @if ($isLowStock)
                            <span class="bb-prod-stock-pill inline-flex items-center gap-1" style="background: #FFF7ED; border-color: #FED7AA; color: #C2410C;">
                                <svg class="h-3 w-3 text-[#C2410C] inline-block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M8.5 14.5A2.5 2.5 0 0 0 11 12c0-1.38-.5-2-1-3-1.072-2.143-.224-4.054 2-6 .5 2.5 2 4.9 4 6.5 2 1.6 3 3.5 3 5.5a7 7 0 1 1-14 0c0-1.153.433-2.294 1-3a2.5 2.5 0 0 0 2.5 2.5z"/></svg>
                                <span>দ্রুত অর্ডার করুন</span>
                            </span>
                        @endif
                    </div>

                    <!-- Book Title -->
                    <h1 class="bb-product-title">
                        {{ $product->name }}@if($binding && !str_contains($product->name, $binding)) <span class="bb-product-binding-badge" style="font-size: 0.85em; font-weight: normal; color: #64748b;">({{ $binding }})</span>@endif
                    </h1>

                    @if ($bestsellerData)
                        <div class="bb-product-bestseller-strip">
                            <a href="{{ route('categories.show', ['category' => $bestsellerData['category']->slug]) }}" class="bb-bestseller-tag-badge" title="{{ $bestsellerData['category']->name }}-এ {{ $bestsellerData['badge_text'] }}">
                                <span class="bb-bestseller-tag-hash">#</span>{{ $bestsellerData['rank_bn'] }} বেস্টসেলার
                            </a>
                            <div class="bb-bestseller-category-label">
                                <span class="bb-bestseller-label-prefix">বিষয়:</span>
                                <a href="{{ route('categories.show', ['category' => $bestsellerData['category']->slug]) }}" class="bb-bestseller-category-link">
                                    {{ $bestsellerData['category']->name }}
                                </a>
                            </div>
                        </div>
                    @endif

                    <!-- Author, Translator & Publisher -->
                    @php
                        $primaryAuthor = $product->authors->first();
                        $primaryTranslator = $product->translators->first();
                        $primaryEditor = $product->editors->first();
                        $productPublisher = $product->publisher;
                    @endphp

                    @if ($product->authors->isNotEmpty() || $product->translators->isNotEmpty() || $product->editors->isNotEmpty() || $productPublisher || $author || $publisher)
                        <div class="bb-product-author-row flex-wrap gap-y-1">
                            @if ($product->authors->isNotEmpty())
                                <span>লেখক: 
                                    @foreach ($product->authors as $auth)
                                        <a href="{{ route('authors.show', ['author' => $auth->slug]) }}" class="bb-product-author-link hover:underline" style="color: #9A7318; text-decoration: none;">
                                            {{ $auth->name_bn ?: $auth->name }}
                                        </a>{{ !$loop->last ? ', ' : '' }}
                                    @endforeach
                                </span>
                            @elseif ($author)
                                <span>লেখক: <strong class="bb-product-author-link">{{ $author }}</strong></span>
                            @endif

                            @if ($product->translators->isNotEmpty())
                                <span class="bb-meta-divider" aria-hidden="true"></span>
                                <span>অনুবাদক: 
                                    @foreach ($product->translators as $trans)
                                        <a href="{{ route('authors.show', ['author' => $trans->slug]) }}" class="bb-product-author-link hover:underline" style="color: #9A7318; text-decoration: none;">
                                            {{ $trans->name_bn ?: $trans->name }}
                                        </a>{{ !$loop->last ? ', ' : '' }}
                                    @endforeach
                                </span>
                            @endif

                            @if ($product->editors->isNotEmpty())
                                @if ($product->authors->isNotEmpty() || $author || $product->translators->isNotEmpty())
                                    <span class="bb-meta-divider" aria-hidden="true"></span>
                                @endif
                                <span>সম্পাদক: 
                                    @foreach ($product->editors as $ed)
                                        <a href="{{ route('authors.show', ['author' => $ed->slug]) }}" class="bb-product-author-link hover:underline" style="color: #9A7318; text-decoration: none;">
                                            {{ $ed->name_bn ?: $ed->name }}
                                        </a>{{ !$loop->last ? ', ' : '' }}
                                    @endforeach
                                </span>
                            @endif

                            @if ($productPublisher)
                                <span class="bb-meta-divider" aria-hidden="true"></span>
                                <span>প্রকাশনী: 
                                    <a href="{{ route('publishers.show', ['publisher' => $productPublisher->id]) }}" class="font-bold hover:underline" style="color: #181512; text-decoration: none;">
                                        {{ $productPublisher->name }}
                                    </a>
                                </span>
                            @elseif ($publisher)
                                <span class="bb-meta-divider" aria-hidden="true"></span>
                                <span>প্রকাশনী: <strong style="color: #181512;">{{ $publisher }}</strong></span>
                            @endif
                        </div>
                    @endif

                    @if ($ratingAverage && $ratingCount > 0)
                        <a href="#product-reviews-section" style="display: inline-flex; align-items: center; gap: 6px; font-family: 'Hind Siliguri', sans-serif; font-size: 13px; margin-bottom: 16px; text-decoration: none;" onclick="document.getElementById('product-reviews-section')?.scrollIntoView({behavior: 'smooth'})">
                            <span class="inline-flex items-center gap-0.5" aria-hidden="true">
                                @for($i = 1; $i <= 5; $i++)
                                    @if($i <= round($ratingAverage))
                                        <svg class="h-3.5 w-3.5 text-amber-500 fill-current" viewBox="0 0 24 24"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                                    @else
                                        <svg class="h-3.5 w-3.5 text-[#DFCEB4]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                                    @endif
                                @endfor
                            </span>
                            <strong style="color: #181512;">{{ number_format((float) $ratingAverage, 1) }}</strong>
                            <span style="color: #8C7E6D;">({{ number_format($ratingCount) }}টি রেটিং ও রিভিউ)</span>
                        </a>
                    @endif

                    <!-- Price Box -->
                    <div class="bb-product-price-box">
                        <span id="product-display-price" class="bb-product-current-price">
                            {{ $currencyPrefix }}{{ number_format($displayPrice, 0) }}
                        </span>

                        @if ($hasDiscount && $comparePrice)
                            <span id="product-compare-price" class="bb-product-compare-price">
                                {{ $currencyPrefix }}{{ number_format($comparePrice, 0) }}
                            </span>
                            <span id="product-savings-pill" class="bb-savings-pill">
                                ৳ {{ number_format($savingsAmount, 0) }} সাশ্রয়
                            </span>
                        @endif

                        @if ($hasOfferQuote)
                            <span style="display: inline-flex; align-items: center; gap: 5px; padding: 3px 10px; border-radius: 9999px; background: #DC2626; color: #FFFFFF; font-size: 12px; font-weight: 700; font-family: 'Hind Siliguri', sans-serif;">
                                <svg class="h-3 w-3 text-white inline-block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M8.5 14.5A2.5 2.5 0 0 0 11 12c0-1.38-.5-2-1-3-1.072-2.143-.224-4.054 2-6 .5 2.5 2 4.9 4 6.5 2 1.6 3 3.5 3 5.5a7 7 0 1 1-14 0c0-1.153.433-2.294 1-3a2.5 2.5 0 0 0 2.5 2.5z"/></svg>
                                <span>{{ $offerBadgeText }}</span>
                            </span>
                        @endif
                    </div>

                    @if ($hasOfferQuote && $activeOffer)
                        <div class="bb-product-offer-banner" style="background: linear-gradient(135deg, #FEF2F2 0%, #FFFBEB 100%); border: 1.5px solid #F87171; border-radius: 12px; padding: 10px 14px; display: flex; align-items: center; justify-content: space-between; gap: 10px; margin-bottom: 16px;">
                            <div style="display: flex; align-items: center; gap: 8px;">
                                <svg class="h-4 w-4 text-[#DC2626] inline-block shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M8.5 14.5A2.5 2.5 0 0 0 11 12c0-1.38-.5-2-1-3-1.072-2.143-.224-4.054 2-6 .5 2.5 2 4.9 4 6.5 2 1.6 3 3.5 3 5.5a7 7 0 1 1-14 0c0-1.153.433-2.294 1-3a2.5 2.5 0 0 0 2.5 2.5z"/></svg>
                                <div style="font-family: 'Hind Siliguri', sans-serif; font-size: 13.5px; font-weight: 700; color: #991B1B;">
                                    <strong>বিশেষ অফার:</strong> {{ $activeOffer->name }} ({{ $offerBadgeText }})
                                </div>
                            </div>
                            @if($activeOffer->slug)
                                <a href="{{ $activeOffer->kind === \App\Enums\OfferKind::Publisher ? route('offers.publishers.show', $activeOffer->slug) : route('offers.show', $activeOffer->slug) }}" style="font-family: 'Hind Siliguri', sans-serif; font-size: 12px; font-weight: 700; color: #DC2626; text-decoration: underline; white-space: nowrap;">
                                    অফারের সকল বই →
                                </a>
                            @endif
                        </div>
                    @endif

                    <!-- Book Notice / Special Note (If provided) -->
                    @if ($notice)
                        <div class="bb-product-notice-banner" style="background: #FFFBEB; border: 1.5px solid #FDE68A; border-radius: 12px; padding: 10px 14px; display: flex; align-items: flex-start; gap: 10px; margin-bottom: 16px;">
                            <svg class="h-4 w-4 text-[#92400E] shrink-0 mt-0.5 inline-block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
                            <div style="font-family: 'Hind Siliguri', sans-serif; font-size: 13.5px; font-weight: 600; color: #92400E; line-height: 1.5;">
                                <strong>বিশেষ বিজ্ঞপ্তি:</strong> {{ $notice }}
                            </div>
                        </div>
                    @endif

                    <!-- Clean Quick Specs Strip -->
                    <div class="bb-quick-specs-strip">
                        @if($edition)
                            <span class="bb-quick-spec-item">
                                <span>সংস্করণ:</span>
                                <strong>{{ $edition }}</strong>
                            </span>
                        @endif
                        @if($pageCount)
                            <span class="bb-quick-spec-item">
                                <span>পৃষ্ঠা:</span>
                                <strong>{{ $pageCount }} পৃষ্ঠা</strong>
                            </span>
                        @endif
                        @if($language)
                            <span class="bb-quick-spec-item">
                                <span>ভাষা:</span>
                                <strong>{{ $language }}</strong>
                            </span>
                        @endif
                        @if($country)
                            <span class="bb-quick-spec-item">
                                <span>দেশ:</span>
                                <strong>{{ $country }}</strong>
                            </span>
                        @endif
                        @if($binding)
                            <span class="bb-quick-spec-item">
                                <span>বাঁধাই:</span>
                                <strong>{{ $binding }}</strong>
                            </span>
                        @endif
                        @if($product->weight_grams)
                            <span class="bb-quick-spec-item">
                                <span>ওজন:</span>
                                <strong>{{ $product->weight_grams }} গ্রাম</strong>
                            </span>
                        @endif
                    </div>

                    <!-- Elegant Clean Pre-order Banner (If Pre-order) -->
                    @if($isPreOrder && $preOrder)
                        <div class="bb-preorder-banner">
                            <div class="bb-preorder-banner-header">
                                <div class="bb-preorder-banner-title">
                                    <svg width="18" height="18" fill="none" stroke="#9A7318" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                    </svg>
                                    <span>{{ setting('pre_order_notice_title', 'প্রি-অর্ডার সংক্রান্ত তথ্য') }}</span>
                                </div>
                                @if($preOrder->expected_release_at)
                                    <span class="bb-preorder-date-pill">
                                        সম্ভাব্য প্রকাশ: {{ $preOrder->expected_release_at->format('d M Y') }}
                                    </span>
                                @endif
                            </div>

                            <p class="bb-preorder-msg">
                                @if(filled($preOrder->customer_message))
                                    {!! nl2br(e($preOrder->customer_message)) !!}
                                @else
                                    @php
                                        $paymentRule = $preOrder->payment_rule;
                                        $fixedAdvanceVal = $preOrder->fixed_advance_amount !== null && $preOrder->fixed_advance_amount !== ''
                                            ? (float) $preOrder->fixed_advance_amount
                                            : (float) setting('preorder_default_advance_fixed', 0);
                                        $percentAdvanceVal = $preOrder->advance_percentage !== null && $preOrder->advance_percentage !== ''
                                            ? (float) $preOrder->advance_percentage
                                            : (float) setting('preorder_default_advance_percentage', 0);
                                        $deliveryChargeVal = $preOrder->required_delivery_charge !== null && $preOrder->required_delivery_charge !== ''
                                            ? (float) $preOrder->required_delivery_charge
                                            : (float) setting('preorder_default_delivery_charge', 0);
                                        $globalPreOrderMsg = (string) setting('pre_order_default_message', '');
                                    @endphp
                                    @if($paymentRule === \App\Enums\PreOrderPaymentRule::FixedAdvance && $fixedAdvanceVal > 0)
                                        এই বইটি বর্তমানে প্রি-অর্ডারে রয়েছে। বুকিং নিশ্চিত করতে <strong>{{ $currencyPrefix }}{{ number_format($fixedAdvanceVal, 0) }}</strong> অগ্রিম প্রদান করতে হবে। বাকি টাকা বই হাতে পাওয়ার পর ক্যাশ অন ডেলিভারিতে পরিশোধযোগ্য।
                                    @elseif($paymentRule === \App\Enums\PreOrderPaymentRule::Percentage && $percentAdvanceVal > 0)
                                        এই বইটি বর্তমানে প্রি-অর্ডারে রয়েছে। বুকিং নিশ্চিত করতে মোট মূল্যের <strong>{{ rtrim(rtrim(number_format($percentAdvanceVal, 2), '0'), '.') }}%</strong> অগ্রিম প্রদান করতে হবে। বাকি টাকা বই হাতে পাওয়ার পর পরিশোধযোগ্য।
                                    @elseif($paymentRule === \App\Enums\PreOrderPaymentRule::Full)
                                        এই বইটি বর্তমানে প্রি-অর্ডারে রয়েছে। প্রি-অর্ডার বুকিং নিশ্চিত করতে সম্পূর্ণ মূল্য অগ্রিম অনলাইন পেমেন্টের মাধ্যমে পরিশোধ করতে হবে।
                                    @elseif($deliveryChargeVal > 0)
                                        এই বইটি বর্তমানে প্রি-অর্ডারে রয়েছে। অগ্রিম শুধুমাত্র ডেলিভারি চার্জ (<strong>{{ $currencyPrefix }}{{ number_format($deliveryChargeVal, 0) }}</strong>) প্রদান করে বুকিং করতে পারবেন। বাকি টাকা বই হাতে পাওয়ার পর ক্যাশ অন ডেলিভারিতে পরিশোধযোগ্য।
                                    @elseif(filled($globalPreOrderMsg))
                                        @php
                                            if (str_contains($globalPreOrderMsg, '{delivery_charge}')) {
                                                $globalPreOrderMsg = str_replace('{delivery_charge}', $currencyPrefix . number_format($deliveryChargeVal, 0), $globalPreOrderMsg);
                                            }
                                        @endphp
                                        {!! nl2br(e($globalPreOrderMsg)) !!}
                                    @else
                                        এই বইটি বর্তমানে প্রি-অর্ডারে রয়েছে। কোন অগ্রিম পেমেন্ট ছাড়াই সরাসরি বুকিং করতে পারবেন। বাকি টাকা বই হাতে পাওয়ার পর ক্যাশ অন ডেলিভারিতে পরিশোধযোগ্য।
                                    @endif
                                @endif
                            </p>
                        </div>
                    @endif

                    @php
                        $hasFullDescription = filled($product->description);
                        $displayShortDescription = filled($product->short_description)
                            ? $product->short_description
                            : ($hasFullDescription ? \Illuminate\Support\Str::limit(strip_tags((string) $product->description), 200) : null);
                    @endphp

                    @if ($displayShortDescription)
                        <p style="font-family: 'Hind Siliguri', sans-serif; font-size: 14.5px; line-height: 1.7; color: #4A4033; padding: 14px 0; border-top: 1px solid #EBE5D8; border-bottom: 1px solid #EBE5D8; margin-bottom: 18px;">
                            {{ $displayShortDescription }}
                            @if ($hasFullDescription)
                                <a href="javascript:void(0)" onclick="scrollToDescriptionTab(event)"
                                   style="display: inline-flex; align-items: center; gap: 4px; font-weight: 700; color: #9A7318; text-decoration: none; margin-left: 6px; cursor: pointer; white-space: nowrap;"
                                   class="hover:underline" title="সম্পূর্ণ বিবরণ পড়ুন">
                                    <span>আরও দেখুন...</span>
                                    <span aria-hidden="true">↓</span>
                                </a>
                            @endif
                        </p>
                    @endif

                    <!-- Order Actions -->
                    @include('products._order-actions', [
                        'product' => $product,
                        'displayPrice' => $displayPrice,
                        'comparePrice' => $comparePrice,
                    ])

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

                    @if(isset($productCombos) && $productCombos->isNotEmpty())
                        <div class="bb-product-combo-crosssell" style="margin-top: 20px; border-radius: 16px; border: 1.5px solid #C9A84C; background: linear-gradient(135deg, #FFFDF9 0%, #FAF5EA 100%); padding: 16px 18px; box-shadow: 0 4px 16px rgba(201, 168, 76, 0.12);">
                            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px; flex-wrap: wrap; gap: 8px;">
                                <div style="display: flex; align-items: center; gap: 8px;">
                                    <span style="display: inline-flex; width: 28px; height: 28px; align-items: center; justify-content: center; border-radius: 8px; background: #181512; color: #D4AF37;">
                                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
                                            <polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline>
                                            <line x1="12" y1="22.08" x2="12" y2="12"></line>
                                        </svg>
                                    </span>
                                    <div>
                                        <h3 style="font-family: 'Hind Siliguri', sans-serif; font-size: 14px; font-weight: 700; color: #181512; margin: 0;">
                                            সাশ্রয়ী কম্বো ও বক্সসেট প্যাকেজ
                                        </h3>
                                        <p style="font-family: 'Hind Siliguri', sans-serif; font-size: 11.5px; color: #786C5E; margin: 0;">
                                            এই বইটি নিচের আকর্ষণীয় কম্বো প্যাকেজেও অন্তর্ভুক্ত রয়েছে
                                        </p>
                                    </div>
                                </div>
                                <span style="font-size: 11px; font-weight: 700; color: #B45309; background: #FEF3C7; padding: 2px 10px; border-radius: 9999px; border: 1px solid #FDE68A;">
                                    বিশেষ সাশ্রয়
                                </span>
                            </div>

                            <div style="display: flex; flex-direction: column; gap: 10px;">
                                @foreach($productCombos as $comboData)
                                    @php
                                        $combo = $comboData->offer;
                                        $comboUrl = $comboData->url();
                                        $comboPrice = $comboData->currentPrice();
                                        $comboOriginal = $comboData->originalPrice();
                                        $comboSavings = $comboData->savings();
                                    @endphp
                                    <div style="display: flex; align-items: center; justify-content: space-between; background: #FFFFFF; border: 1px solid #EBE1CF; border-radius: 12px; padding: 10px 14px; flex-wrap: wrap; gap: 10px;">
                                        <div style="display: flex; align-items: center; gap: 12px; min-width: 200px;">
                                            @if($comboData->hasCustomImage())
                                                <img src="{{ image_thumb($comboData->customImageUrl(), 100, 133, 78, 'webp') }}" alt="{{ $combo->name }}" style="width: 44px; height: 58px; object-fit: cover; border-radius: 6px; border: 1px solid #E6D7B8;" loading="lazy">
                                            @else
                                                <div style="width: 44px; height: 58px; background: #FAF5EA; border-radius: 6px; border: 1px solid #E6D7B8; display: flex; align-items: center; justify-content: center; color: #8C6314;">
                                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                                                        <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                                                    </svg>
                                                </div>
                                            @endif
                                            <div>
                                                <a href="{{ $comboUrl }}" style="font-family: 'Hind Siliguri', sans-serif; font-size: 14px; font-weight: 700; color: #181512; text-decoration: none;" class="hover:underline">
                                                    {{ $combo->name }}
                                                </a>
                                                <div style="display: flex; align-items: center; gap: 8px; margin-top: 3px; font-family: 'Hind Siliguri', sans-serif; font-size: 12px;">
                                                    <span style="font-weight: 700; color: #181512;">{{ $comboPrice }}</span>
                                                    @if($comboOriginal)
                                                        <span style="color: #9CA3AF; text-decoration: line-through;">{{ $comboOriginal }}</span>
                                                    @endif
                                                    @if($comboSavings)
                                                        <span style="color: #15803D; font-weight: 700; background: #DCFCE7; padding: 1px 6px; border-radius: 4px;">
                                                            সাশ্রয় {{ $comboSavings }}
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                        <div style="display: flex; align-items: center; gap: 8px;">
                                            <button type="button"
                                                    data-combo-add="{{ $combo->id }}"
                                                    data-combo-quantity="1"
                                                    style="font-family: 'Hind Siliguri', sans-serif; font-size: 12px; font-weight: 700; background: #181512; color: #FAF5EA; padding: 6px 14px; border-radius: 8px; border: 1px solid #C9A84C; cursor: pointer; transition: all 0.2s;"
                                                    class="hover:brightness-125">
                                                প্যাকেজ কিনুন
                                            </button>
                                            <a href="{{ $comboUrl }}" style="font-family: 'Hind Siliguri', sans-serif; font-size: 12px; font-weight: 600; color: #8A6315; padding: 6px 10px; border-radius: 8px; border: 1px solid #E5D5B8; text-decoration: none;" class="hover:bg-amber-50">
                                                বিস্তারিত →
                                            </a>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </section>
            </div>
        </article>

        <!-- Product Information Tabs -->
        <section class="bb-product-tabs-wrapper">
            <div class="bb-tabs-nav" role="tablist" aria-label="বইয়ের বিস্তারিত তথ্যাবলী">
                <button type="button" class="bb-tab-btn active product-tab-btn"
                    role="tab" aria-selected="true" aria-controls="product-panel-description"
                    id="product-tab-description" data-tab-target="description">
                    <span class="bb-tab-label-short">বিবরণ</span>
                    <span class="bb-tab-label-full">বইয়ের বিবরণ</span>
                </button>
                <button type="button" class="bb-tab-btn product-tab-btn"
                    role="tab" aria-selected="false" aria-controls="product-panel-specifications"
                    id="product-tab-specifications" data-tab-target="specifications">
                    <span class="bb-tab-label-short">স্পেসিফিকেশন</span>
                    <span class="bb-tab-label-full">সম্পূর্ণ স্পেসিফিকেশন</span>
                </button>
                @if ($product->authors->isNotEmpty())
                    <button type="button" class="bb-tab-btn product-tab-btn"
                        role="tab" aria-selected="false" aria-controls="product-panel-author"
                        id="product-tab-author" data-tab-target="author">
                        <span class="bb-tab-label-short">লেখক</span>
                        <span class="bb-tab-label-full">লেখক পরিচিতি</span>
                    </button>
                @endif
                <button type="button" class="bb-tab-btn"
                    onclick="document.getElementById('product-reviews-section')?.scrollIntoView({behavior: 'smooth'})">
                    <span class="bb-tab-label-short">রিভিউ ({{ $reviewsCount }})</span>
                    <span class="bb-tab-label-full">রিভিউ ও রেটিং ({{ $reviewsCount }})</span>
                </button>
            </div>

            <!-- Tab 1: বিবরণ (Description / Review) -->
            <div id="product-panel-description" class="bb-tab-content product-tab-panel"
                role="tabpanel" aria-labelledby="product-tab-description" data-tab-panel="description">
                @if ($product->description || $product->short_description)
                    <div class="bb-readmore-wrapper">
                        <div class="bb-readmore-content" data-clamp-height="160" style="font-size: 15px; line-height: 1.85; color: #383025;">
                            {!! nl2br(e($product->description ?: $product->short_description)) !!}
                            <div class="bb-readmore-fade"></div>
                        </div>
                        <button type="button" class="bb-readmore-btn" aria-expanded="false">
                            <span>আরও দেখুন</span>
                            <svg class="bb-readmore-chevron" width="12" height="12" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
                        </button>
                    </div>
                @else
                    <p style="color: #8C7E6D;">এই বইটির বিস্তারিত বিবরণ এখনো যোগ করা হয়নি।</p>
                @endif
            </div>

            <!-- Tab 2: সম্পূর্ণ স্পেসিফিকেশন (Rokomari / Wafilife Style Structured Table) -->
            <div id="product-panel-specifications" class="bb-tab-content product-tab-panel hidden" role="tabpanel"
                aria-labelledby="product-tab-specifications" data-tab-panel="specifications">
                <div style="overflow-x: auto;">
                    <table class="bb-spec-table">
                        <tbody>
                            <tr>
                                <th>বইয়ের নাম</th>
                                <td><strong style="color: #181512;">{{ $product->name }}</strong></td>
                            </tr>

                            @if ($product->authors->isNotEmpty())
                                <tr>
                                    <th>লেখক</th>
                                    <td>
                                        @foreach ($product->authors as $auth)
                                            <a href="{{ route('authors.show', ['author' => $auth->slug]) }}" class="bb-spec-link">
                                                {{ $auth->name_bn ?: $auth->name }}
                                            </a>{{ !$loop->last ? ', ' : '' }}
                                        @endforeach
                                    </td>
                                </tr>
                            @elseif ($author)
                                <tr>
                                    <th>লেখক</th>
                                    <td><strong style="color: #181512;">{{ $author }}</strong></td>
                                </tr>
                            @endif

                            @if ($product->translators->isNotEmpty())
                                <tr>
                                    <th>অনুবাদক</th>
                                    <td>
                                        @foreach ($product->translators as $trans)
                                            <a href="{{ route('authors.show', ['author' => $trans->slug]) }}" class="bb-spec-link">
                                                {{ $trans->name_bn ?: $trans->name }}
                                            </a>{{ !$loop->last ? ', ' : '' }}
                                        @endforeach
                                    </td>
                                </tr>
                            @endif

                            @if ($product->editors->isNotEmpty())
                                <tr>
                                    <th>সম্পাদক</th>
                                    <td>
                                        @foreach ($product->editors as $ed)
                                            <a href="{{ route('authors.show', ['author' => $ed->slug]) }}" class="bb-spec-link">
                                                {{ $ed->name_bn ?: $ed->name }}
                                            </a>{{ !$loop->last ? ', ' : '' }}
                                        @endforeach
                                    </td>
                                </tr>
                            @endif

                            @if ($product->publisher)
                                <tr>
                                    <th>প্রকাশনী</th>
                                    <td>
                                        <a href="{{ route('publishers.show', ['publisher' => $product->publisher_id]) }}" class="bb-spec-link">
                                            {{ $product->publisher->name }}
                                        </a>
                                    </td>
                                </tr>
                            @elseif ($publisher)
                                <tr>
                                    <th>প্রকাশনী</th>
                                    <td><strong style="color: #181512;">{{ $publisher }}</strong></td>
                                </tr>
                            @endif

                            @if ($product->categories->isNotEmpty())
                                <tr>
                                    <th>বিষয়</th>
                                    <td>
                                        @foreach ($product->categories as $cat)
                                            <a href="{{ route('categories.show', ['category' => $cat->slug]) }}" class="bb-spec-cat-pill">
                                                {{ $cat->name }}
                                            </a>
                                        @endforeach
                                    </td>
                                </tr>
                            @endif

                            @if ($edition)
                                <tr>
                                    <th>সংস্করণ</th>
                                    <td>{{ $edition }}</td>
                                </tr>
                            @endif

                            @if ($pageCount)
                                <tr>
                                    <th>পৃষ্ঠা সংখ্যা</th>
                                    <td>{{ $pageCount }} পৃষ্ঠা</td>
                                </tr>
                            @endif

                            @if ($isbn)
                                <tr>
                                    <th>আইএসবিএন</th>
                                    <td style="font-family: monospace; font-size: 14.5px; font-weight: 700; color: #181512;">{{ $isbn }}</td>
                                </tr>
                            @endif

                            @if ($language)
                                <tr>
                                    <th>ভাষা</th>
                                    <td>{{ $language }}</td>
                                </tr>
                            @endif

                            @if ($country)
                                <tr>
                                    <th>দেশ</th>
                                    <td>{{ $country }}</td>
                                </tr>
                            @endif

                            @if ($binding)
                                <tr>
                                    <th>বাঁধাই</th>
                                    <td>{{ $binding }}</td>
                                </tr>
                            @endif

                            @if ($product->weight_grams)
                                <tr>
                                    <th>ওজন</th>
                                    <td>{{ $product->weight_grams }} গ্রাম</td>
                                </tr>
                            @endif

                            @if ($dimensions)
                                <tr>
                                    <th>মাত্রা / আকার</th>
                                    <td>{{ $dimensions }}</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Tab 3: লেখক পরিচিতি (Author Bio Cards) -->
            @if ($product->authors->isNotEmpty())
                <div id="product-panel-author" class="bb-tab-content product-tab-panel hidden" role="tabpanel"
                    aria-labelledby="product-tab-author" data-tab-panel="author">
                    <div class="space-y-4">
                            @foreach ($product->authors as $auth)
                                <div class="bb-author-bio-card">
                                    <div class="bb-author-bio-avatar">
                                        @if ($auth->photo_url)
                                            <img src="{{ $auth->photo_url }}" alt="{{ $auth->name_bn ?: $auth->name }}" loading="lazy">
                                        @else
                                            <span style="font-family: 'Hind Siliguri', sans-serif; font-size: 32px; font-weight: 700; color: #C9A84C;">
                                                {{ mb_substr($auth->name_bn ?: $auth->name, 0, 1) }}
                                            </span>
                                        @endif
                                    </div>

                                    <div class="flex-1 text-left">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <span style="font-size: 11px; font-weight: 700; color: #9A7318; background: #FAF5EA; border: 1px solid #E5D5B8; padding: 1px 8px; border-radius: 9999px;">
                                                লেখক
                                            </span>
                                            <h3 style="font-family: 'Hind Siliguri', sans-serif; font-size: 20px; font-weight: 700; color: #181512; margin: 0;">
                                                {{ $auth->name_bn ?: $auth->name }}
                                            </h3>
                                            @if ($auth->name_bn && $auth->name)
                                                <span style="font-size: 13px; color: #8C7E6D;">({{ $auth->name }})</span>
                                            @endif
                                        </div>

                                        <div class="bb-readmore-wrapper">
                                            <div class="bb-readmore-content" data-clamp-height="78" style="font-size: 14px; line-height: 1.7; color: #4A4033; margin-top: 8px;">
                                                {{ $auth->bio_bn ?: $auth->bio ?: 'লেখকের বিস্তারিত পরিচিতি ও প্রকাশিত গ্রন্থাবলী সম্পর্কে জানতে নিচের বাটনে ক্লিক করুন।' }}
                                                <div class="bb-readmore-fade"></div>
                                            </div>
                                            <button type="button" class="bb-readmore-btn" aria-expanded="false">
                                                <span>আরও দেখুন</span>
                                                <svg class="bb-readmore-chevron" width="12" height="12" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
                                            </button>
                                        </div>

                                        @php
                                            $isFollowingThisAuthor = auth('customer')->check() ? auth('customer')->user()->isFollowing($auth) : false;
                                        @endphp
                                        <div class="flex items-center gap-3 mt-4 flex-wrap">
                                            <button type="button" 
                                                    id="author-follow-btn-{{ $auth->id }}" 
                                                    onclick="toggleProductAuthorFollow('{{ route('follow.author', $auth->slug) }}', {{ $auth->id }})" 
                                                    style="{{ $isFollowingThisAuthor ? 'background: #181512; color: #FAF5EA; border: 1.5px solid #C9A84C;' : 'background: linear-gradient(135deg, #D4AF37, #C29B27); color: #181512; border: 1.5px solid #C9A84C;' }} font-family: 'Hind Siliguri', sans-serif; font-size: 13px; font-weight: 700; height: 38px; padding: 0 18px; border-radius: 9999px; cursor: pointer; transition: all 0.2s ease; display: inline-flex; align-items: center; justify-content: center; gap: 6px; box-shadow: 0 2px 8px rgba(201, 168, 76, 0.25);">
                                                <i id="author-follow-icon-{{ $auth->id }}" class="fas {{ $isFollowingThisAuthor ? 'fa-check' : 'fa-plus' }}"></i>
                                                <span id="author-follow-text-{{ $auth->id }}">{{ $isFollowingThisAuthor ? 'অনুসরণ করছেন' : 'অনুসরণ করুন' }}</span>
                                            </button>
                                            <a href="{{ route('authors.show', ['author' => $auth->slug]) }}" 
                                               style="background: #181512; color: #FAF5EA; border: 1.5px solid #181512; font-family: 'Hind Siliguri', sans-serif; font-size: 13px; font-weight: 700; height: 38px; padding: 0 18px; border-radius: 9999px; text-decoration: none; transition: all 0.2s ease; display: inline-flex; align-items: center; justify-content: center; gap: 6px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);"
                                               onmouseover="this.style.background='#C9A84C';this.style.borderColor='#C9A84C';this.style.color='#181512';"
                                               onmouseout="this.style.background='#181512';this.style.borderColor='#181512';this.style.color='#FAF5EA';">
                                                <span>{{ $auth->name_bn ?: $auth->name }}-এর সকল বই দেখুন</span>
                                                <span aria-hidden="true">→</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                </div>
            @endif
        </section>

        <!-- Reviews & Ratings Section (Wafilife Style) -->
        <section id="product-reviews-section" class="bb-reviews-card" style="background: #ffffff; border: 1.5px solid #EBE5D8; border-radius: 16px; padding: 28px; margin-top: 36px; box-shadow: 0 4px 20px rgba(24, 21, 18, 0.04);">
            <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #F0EAE1; padding-bottom: 16px; margin-bottom: 24px; flex-wrap: wrap; gap: 12px;">
                <div>
                    <h2 style="font-family: 'Hind Siliguri', sans-serif; font-size: 22px; font-weight: 700; color: #181512; margin: 0;">
                        রিভিউ এবং রেটিং
                    </h2>
                    <p style="font-family: 'Hind Siliguri', sans-serif; font-size: 13.5px; color: #8C7E6D; margin: 4px 0 0 0;">
                        এই বই সম্পর্কে পাঠকদের মতামত ও রেটিং
                    </p>
                </div>

                @auth('customer')
                    <button type="button" id="btn-open-review-form" class="bb-write-review-btn" onclick="toggleReviewForm()">
                        <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="margin-right: 6px;">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                        <span>আপনার রিভিউটি লিখুন</span>
                    </button>
                @else
                    <a href="{{ route('customer.login', ['redirect' => url()->current()]) }}" class="bb-write-review-btn" style="text-decoration: none;">
                        <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="margin-right: 6px;">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                        </svg>
                        <span>রিভিউ দিতে লগইন করুন</span>
                    </a>
                @endauth
            </div>

            <!-- Rating Breakdown Grid -->
            <div class="bb-rating-breakdown-grid">
                <!-- Left: Big Rating Number & Stars -->
                <div class="bb-rating-score-box">
                    <div class="bb-rating-score-number">
                        {{ number_format($reviewsAverage, 2) }}
                    </div>
                    <div class="inline-flex items-center gap-1 my-2">
                        @for ($i = 1; $i <= 5; $i++)
                            @if ($i <= round($reviewsAverage))
                                <svg class="h-5 w-5 text-amber-500 fill-current" viewBox="0 0 24 24"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                            @else
                                <svg class="h-5 w-5 text-[#DFCEB4]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                            @endif
                        @endfor
                    </div>
                    <div style="font-family: 'Hind Siliguri', sans-serif; font-size: 13.5px; color: #8C7E6D;">
                        {{ $reviewsCount }} টি রেটিং ও রিভিউ
                    </div>
                </div>

                <!-- Right: 5 Star Progress Bars -->
                <div class="bb-rating-bars-box">
                    @for ($star = 5; $star >= 1; $star--)
                        @php
                            $count = $starCounts[$star] ?? 0;
                            $percent = $reviewsCount > 0 ? round(($count / $reviewsCount) * 100) : 0;
                        @endphp
                        <div style="display: flex; align-items: center; gap: 12px; font-family: 'Hind Siliguri', sans-serif; font-size: 13px;">
                            <div style="width: 70px; color: #4A4033; display: flex; align-items: center; gap: 4px;">
                                <svg class="h-3.5 w-3.5 text-amber-500 fill-current shrink-0" viewBox="0 0 24 24"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                                <span>{{ $star }} স্টার</span>
                            </div>
                            <div style="flex: 1; height: 9px; background: #EFE9DE; border-radius: 6px; overflow: hidden; position: relative;">
                                <div style="width: {{ $percent }}%; height: 100%; background: #F59E0B; border-radius: 6px; transition: width 0.3s ease;"></div>
                            </div>
                            <div style="width: 35px; text-align: right; color: #8C7E6D; font-weight: 600;">
                                {{ $count }}
                            </div>
                        </div>
                    @endfor
                </div>
            </div>

            @auth('customer')
                <!-- Review Submission Card -->
                <div id="review-submission-box" class="bb-review-form-box" style="display: none; background: #FAF5EA; border: 1.5px solid #E6D7B8; border-radius: 12px; padding: 22px; margin-bottom: 28px;">
                    <h3 style="font-family: 'Hind Siliguri', sans-serif; font-size: 18px; font-weight: 700; color: #181512; margin: 0 0 14px 0;">
                        আপনার মূল্যবান মতামত দিন
                    </h3>

                    <div id="review-feedback-alert" style="display: none; padding: 12px 16px; border-radius: 8px; margin-bottom: 16px; font-size: 14px;"></div>

                    <form id="storefrontReviewForm" action="{{ route('customer.reviews.store', $product->slug) }}" method="POST">
                        @csrf
                        <!-- Star Selector -->
                        <div style="margin-bottom: 16px;">
                            <label style="display: block; font-family: 'Hind Siliguri', sans-serif; font-size: 14px; font-weight: 700; color: #181512; margin-bottom: 6px;">
                                আপনার রেটিং নির্বাচন করুন <span style="color: #EF4444;">*</span>
                            </label>
                            <div class="bb-star-rating-selector" style="display: inline-flex; flex-direction: row-reverse; gap: 4px;">
                                @for ($s = 5; $s >= 1; $s--)
                                    <input type="radio" id="star-{{ $s }}" name="rating" value="{{ $s }}" style="display: none;" {{ $s === 5 ? 'checked' : '' }}>
                                    <label for="star-{{ $s }}" class="bb-star-label" title="{{ $s }} Star" style="cursor: pointer; color: #D1D5DB; transition: color 0.15s ease; display: inline-flex; align-items: center; justify-content: center; padding: 2px;">
                                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="currentColor"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                                    </label>
                                @endfor
                            </div>
                        </div>

                        <!-- Review Title -->
                        <div style="margin-bottom: 16px;">
                            <label for="review-title" style="display: block; font-family: 'Hind Siliguri', sans-serif; font-size: 14px; font-weight: 700; color: #181512; margin-bottom: 6px;">
                                রিভিউয়ের শিরোনাম (ঐচ্ছিক)
                            </label>
                            <input type="text" id="review-title" name="title" placeholder="যেমন: অসাধারণ শিক্ষণীয় একটি বই" maxlength="160" style="width: 100%; border: 1px solid #D1C7B7; border-radius: 8px; padding: 10px 14px; font-family: 'Hind Siliguri', sans-serif; font-size: 14px; background: #FFFFFF;">
                        </div>

                        <!-- Review Body -->
                        <div style="margin-bottom: 16px;">
                            <label for="review-body" style="display: block; font-family: 'Hind Siliguri', sans-serif; font-size: 14px; font-weight: 700; color: #181512; margin-bottom: 6px;">
                                আপনার বিস্তারিত মতামত <span style="color: #EF4444;">*</span>
                            </label>
                            <textarea id="review-body" name="body" rows="4" required placeholder="বইটির ভালো লাগা দিকগুলো ও বিস্তারিত মতামত লিখুন..." style="width: 100%; border: 1px solid #D1C7B7; border-radius: 8px; padding: 10px 14px; font-family: 'Hind Siliguri', sans-serif; font-size: 14px; background: #FFFFFF; resize: vertical;"></textarea>
                        </div>

                        <div style="display: flex; justify-content: flex-end; gap: 10px;">
                            <button type="button" class="btn-secondary-custom" onclick="toggleReviewForm()" style="padding: 9px 18px; border-radius: 8px; border: 1px solid #D1C7B7; background: #FFFFFF; color: #4A4033; font-family: 'Hind Siliguri', sans-serif; font-weight: 600; cursor: pointer;">
                                বাতিল
                            </button>
                            <button type="submit" id="btn-submit-review" style="padding: 9px 24px; border-radius: 8px; border: none; background: #181512; color: #E8C96A; font-family: 'Hind Siliguri', sans-serif; font-weight: 700; font-size: 14px; cursor: pointer; display: inline-flex; align-items: center; gap: 6px;">
                                <span>রিভিউ জমা দিন</span>
                                <span aria-hidden="true">→</span>
                            </button>
                        </div>
                    </form>
                </div>
            @endauth

            <!-- Reviews List -->
            <div class="bb-reviews-list">
                @forelse ($approvedReviews as $review)
                    <div class="bb-review-item" style="padding: 20px 0; border-bottom: 1px solid #F0EAE1;">
                        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 10px; flex-wrap: wrap; gap: 8px;">
                            <div style="display: flex; align-items: center; gap: 12px;">
                                @if ($review->customer?->photo_url)
                                    <img src="{{ $review->customer->photo_url }}" alt="" style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover; border: 1.5px solid #E8C96A;">
                                @else
                                    <div style="width: 40px; height: 40px; border-radius: 50%; background: #181512; color: #E8C96A; display: flex; align-items: center; justify-content: center; font-family: 'Hind Siliguri', sans-serif; font-weight: 700; font-size: 15px;">
                                        {{ mb_substr($review->customer?->name ?: 'ক', 0, 1) }}
                                    </div>
                                @endif
                                <div>
                                    <div style="font-family: 'Hind Siliguri', sans-serif; font-weight: 700; font-size: 15px; color: #181512;">
                                        {{ $review->customer?->name ?: 'গ্রাহক' }}
                                    </div>
                                    <div style="display: flex; align-items: center; gap: 8px; margin-top: 2px;">
                                        <div class="inline-flex items-center gap-0.5">
                                            @for ($i = 1; $i <= 5; $i++)
                                                @if ($i <= $review->rating)
                                                    <svg class="h-3.5 w-3.5 text-amber-500 fill-current" viewBox="0 0 24 24"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                                                @else
                                                    <svg class="h-3.5 w-3.5 text-[#DFCEB4]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                                                @endif
                                            @endfor
                                        </div>
                                        <span style="font-family: 'Hind Siliguri', sans-serif; font-size: 12px; color: #8C7E6D;">
                                            {{ $review->created_at?->format('d M Y') }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            @if ($review->is_verified_purchase)
                                <span style="font-family: 'Hind Siliguri', sans-serif; font-size: 11.5px; font-weight: 600; color: #047857; background: #ECFDF5; border: 1px solid #A7F3D0; padding: 3px 8px; border-radius: 20px; display: inline-flex; align-items: center; gap: 4px;">
                                    <svg width="12" height="12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                    ভেরিফাইড ক্রেতা
                                </span>
                            @endif
                        </div>

                        @if ($review->title)
                            <h4 style="font-family: 'Hind Siliguri', sans-serif; font-size: 16px; font-weight: 700; color: #181512; margin: 8px 0 6px 0;">
                                {{ $review->title }}
                            </h4>
                        @endif

                        <p style="font-family: 'Hind Siliguri', sans-serif; font-size: 14.5px; line-height: 1.75; color: #383025; margin: 0; white-space: pre-wrap;">
                            {{ $review->body }}
                        </p>
                    </div>
                @empty
                    <div style="text-align: center; padding: 40px 16px; color: #8C7E6D;">
                        <div class="inline-flex items-center justify-center gap-1.5 mb-2">
                            @for ($s = 1; $s <= 5; $s++)
                                <svg class="h-6 w-6 text-[#DFCEB4]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                            @endfor
                        </div>
                        <h4 style="font-family: 'Hind Siliguri', sans-serif; font-size: 17px; font-weight: 700; color: #4A4033; margin: 0 0 4px 0;">
                            এখনো কোনো রিভিউ দেওয়া হয়নি
                        </h4>
                        <p style="font-family: 'Hind Siliguri', sans-serif; font-size: 13.5px; margin: 0;">
                            এই বইটি পড়া হয়ে থাকলে আপনার মূল্যবান মতামত ও রেটিং প্রথম ব্যক্তি হিসেবে শেয়ার করুন!
                        </p>
                    </div>
                @endforelse

                {{-- Pagination --}}
                @if ($approvedReviews->hasPages())
                    <div style="margin-top: 24px; display: flex; justify-content: center;">
                        {{ $approvedReviews->links('components.pagination') }}
                    </div>
                @endif
            </div>
        </section>

        <!-- Related Products Section -->
        @if ($relatedProducts->isNotEmpty())
            <section style="margin-top: 50px;" aria-labelledby="related-products-title">
                <div class="bb-section-header">
                    <div>
                        <h2 id="related-products-title" class="bb-section-title">
                            একই বিষয়ের অন্যান্য বই
                        </h2>
                    </div>
                    @if ($primaryCategory)
                        <a href="{{ route('categories.show', ['category' => $primaryCategory->slug]) }}" class="bb-see-all-btn">
                            <span>সব দেখুন</span>
                            <span class="bb-see-all-arrow">→</span>
                        </a>
                    @endif
                </div>

                <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5">
                    @foreach ($relatedProducts as $relatedProduct)
                        @include('components._product-card', ['product' => $relatedProduct])
                    @endforeach
                </div>
            </section>
        @endif
    </main>

    <script type="application/ld+json">{!! json_encode($structuredData, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const btns = Array.from(document.querySelectorAll('.product-tab-btn'));
            const panels = Array.from(document.querySelectorAll('.product-tab-panel'));
            btns.forEach(btn => {
                btn.addEventListener('click', function() {
                    const target = this.getAttribute('data-tab-target');
                    btns.forEach(b => {
                        const isActive = b.getAttribute('data-tab-target') === target;
                        b.classList.toggle('active', isActive);
                        b.setAttribute('aria-selected', isActive ? 'true' : 'false');
                    });
                    panels.forEach(p => {
                        p.classList.toggle('hidden', p.getAttribute('data-tab-panel') !== target);
                    });
                });
            });
        });

        function scrollToDescriptionTab(event) {
            if (event) {
                event.preventDefault();
                event.stopPropagation();
            }
            const tabBtn = document.getElementById('product-tab-description');
            if (tabBtn) {
                tabBtn.click();
            }
            const target = document.querySelector('.bb-product-tabs-wrapper') || tabBtn;
            if (target) {
                const header = document.querySelector('header') || document.querySelector('.bb-header') || document.querySelector('nav');
                const headerHeight = header ? (header.offsetHeight || 80) : 80;
                const elementPosition = target.getBoundingClientRect().top;
                const offsetPosition = elementPosition + window.pageYOffset - (headerHeight + 25);
                window.scrollTo({
                    top: Math.max(0, offsetPosition),
                    behavior: 'smooth'
                });
            }
        }

        function toggleProductAuthorFollow(url, authorId) {
            const btn = document.getElementById('author-follow-btn-' + authorId);
            const icon = document.getElementById('author-follow-icon-' + authorId);
            const text = document.getElementById('author-follow-text-' + authorId);
            
            if (!btn) return;
            btn.style.opacity = '0.6';
            btn.disabled = true;

            fetch(url, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                }
            })
            .then(async res => {
                if (res.status === 401) {
                    const data = await res.json();
                    window.location.href = data.login_url || '{{ route('customer.login') }}';
                    return;
                }
                return res.json();
            })
            .then(data => {
                if (!data) return;
                if (data.status === 'success') {
                    if (data.following) {
                        btn.style.background = '#181512';
                        btn.style.color = '#FAF5EA';
                        btn.style.border = '1.5px solid #C9A84C';
                        if (icon) icon.className = 'fas fa-check';
                        if (text) text.textContent = 'অনুসরণ করছেন';
                    } else {
                        btn.style.background = 'linear-gradient(135deg, #C9A84C, #A37C2C)';
                        btn.style.color = '#181512';
                        btn.style.border = '1.5px solid #C9A84C';
                        if (icon) icon.className = 'fas fa-plus';
                        if (text) text.textContent = 'অনুসরণ করুন';
                    }
                }
            })
            .catch(err => console.error(err))
            .finally(() => {
                btn.style.opacity = '1';
                btn.disabled = false;
            });
        }
    </script>

    <style>
        /* Bestseller Badge Strip */
        .bb-product-bestseller-strip {
            display: inline-flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 6px;
            margin-bottom: 12px;
        }
        .bb-bestseller-tag-badge {
            display: inline-flex;
            align-items: center;
            gap: 2px;
            background: linear-gradient(135deg, #D33E1A 0%, #C03210 100%);
            color: #FFFFFF !important;
            font-family: 'Hind Siliguri', sans-serif;
            font-size: 12px;
            font-weight: 700;
            padding: 3px 10px 4px 10px;
            border-radius: 4px;
            text-decoration: none !important;
            box-shadow: 0 1px 3px rgba(192, 50, 16, 0.25);
            transition: all 0.2s ease;
            line-height: 1.2;
        }
        .bb-bestseller-tag-badge:hover {
            opacity: 0.92;
            transform: translateY(-1px);
            box-shadow: 0 3px 6px rgba(192, 50, 16, 0.35);
        }
        .bb-bestseller-tag-hash {
            font-family: inherit;
            font-weight: 800;
        }
        .bb-bestseller-category-label {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-family: 'Hind Siliguri', sans-serif;
            font-size: 13.5px;
            color: #5C5243;
        }
        .bb-bestseller-label-prefix {
            color: #786C5D;
            font-weight: 500;
        }
        .bb-bestseller-category-link {
            color: #181512;
            font-weight: 700;
            text-decoration: none;
            transition: color 0.15s ease;
        }
        .bb-bestseller-category-link:hover {
            color: #C03210;
            text-decoration: underline;
        }

        .bb-write-review-btn {
            display: inline-flex;
            align-items: center;
            padding: 9px 18px;
            background: #FAF5EA;
            border: 1.5px solid #C9A84C;
            border-radius: 8px;
            color: #181512;
            font-family: 'Hind Siliguri', sans-serif;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .bb-write-review-btn:hover {
            background: #181512;
            color: #E8C96A;
            border-color: #181512;
        }
        .bb-star-rating-selector input:checked ~ label,
        .bb-star-rating-selector label:hover,
        .bb-star-rating-selector label:hover ~ label {
            color: #F59E0B !important;
        }
        @media (max-width: 640px) {
            .bb-rating-breakdown-grid {
                grid-template-columns: 1fr !important;
                gap: 20px !important;
            }
            .bb-rating-breakdown-grid > div:first-child {
                border-right: none !important;
                border-bottom: 1px solid #F0EAE1;
                padding-right: 0 !important;
                padding-bottom: 16px;
            }
        }
    </style>

    <script>
        function toggleReviewForm() {
            const box = document.getElementById('review-submission-box');
            if (box) {
                if (box.style.display === 'none' || !box.style.display) {
                    box.style.display = 'block';
                    box.scrollIntoView({ behavior: 'smooth', block: 'center' });
                } else {
                    box.style.display = 'none';
                }
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('storefrontReviewForm');
            const feedback = document.getElementById('review-feedback-alert');
            const submitBtn = document.getElementById('btn-submit-review');

            if (form) {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    if (submitBtn) {
                        submitBtn.disabled = true;
                        submitBtn.innerHTML = 'জমা হচ্ছে...';
                    }

                    const formData = new FormData(form);

                    fetch(form.action, {
                        method: 'POST',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json',
                        },
                        body: formData
                    })
                    .then(async res => {
                        const data = await res.json().catch(() => ({}));
                        return { status: res.status, data };
                    })
                    .then(({ status, data }) => {
                        if (submitBtn) {
                            submitBtn.disabled = false;
                            submitBtn.innerHTML = '<span>রিভিউ জমা দিন</span> <span aria-hidden="true">→</span>';
                        }

                        if (feedback) {
                            feedback.style.display = 'block';
                            if (status >= 200 && status < 300 && data.success) {
                                feedback.style.background = '#ECFDF5';
                                feedback.style.border = '1px solid #A7F3D0';
                                feedback.style.color = '#065F46';
                                feedback.innerHTML = '<strong>' + (data.message || 'ধন্যবাদ! আপনার রিভিউটি সফলভাবে জমা হয়েছে। অ্যাডমিন অনুমোদনের পর এটি প্রদর্শিত হবে।') + '</strong>';
                                form.reset();
                                setTimeout(() => {
                                    feedback.style.display = 'none';
                                    toggleReviewForm();
                                }, 5000);
                            } else {
                                feedback.style.background = '#FEF2F2';
                                feedback.style.border = '1px solid #FECACA';
                                feedback.style.color = '#991B1B';
                                feedback.innerHTML = '<strong>' + (data.message || 'রিভিউ জমা দিতে সমস্যা হয়েছে। অনুগ্রহ করে সকল তথ্য সঠিকভাবে পূরণ করুন।') + '</strong>';
                            }
                        }
                    })
                    .catch(err => {
                        if (submitBtn) {
                            submitBtn.disabled = false;
                            submitBtn.innerHTML = '<span>রিভিউ জমা দিন</span> <span aria-hidden="true">→</span>';
                        }
                        if (feedback) {
                            feedback.style.display = 'block';
                            feedback.style.background = '#FEF2F2';
                            feedback.style.border = '1px solid #FECACA';
                            feedback.style.color = '#991B1B';
                            feedback.innerHTML = '<strong>নেটওয়ার্ক ত্রুটি হয়েছে। অনুগ্রহ করে আবার চেষ্টা করুন।</strong>';
                        }
                    });
                });
            }
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const qtyInput = document.getElementById('product-quantity');
            const savingsPill = document.getElementById('product-savings-pill');
            const actions = document.getElementById('product-order-actions');
            if (qtyInput && savingsPill && actions) {
                const unitPrice = Number(actions.dataset.unitPrice || 0);
                const comparePrice = Number(actions.dataset.comparePrice || 0);
                const unitSavings = Math.max(0, comparePrice - unitPrice);
                if (unitSavings > 0) {
                    const updateSavings = () => {
                        const qty = Math.max(1, parseInt(qtyInput.value || '1', 10));
                        savingsPill.textContent = '৳ ' + Math.round(unitSavings * qty).toLocaleString('en-US') + ' সাশ্রয়';
                    };
                    qtyInput.addEventListener('input', updateSavings);
                    qtyInput.addEventListener('change', updateSavings);
                    document.querySelector('.js-qty-plus')?.addEventListener('click', () => setTimeout(updateSavings, 10));
                    document.querySelector('.js-qty-minus')?.addEventListener('click', () => setTimeout(updateSavings, 10));
                }
            }
        });
    </script>

    @if (($product->is_in_stock || $isPreOrder))
        <!-- Mobile Sticky Bottom Floating Action Bar -->
        <div class="bb-mobile-sticky-bar" aria-label="মোবাইল দ্রুত অর্ডার বার">
            <div class="bb-mobile-sticky-info">
                <span class="bb-mobile-sticky-title" title="{{ $product->name }}">{{ $product->name }}</span>
                <span class="bb-mobile-sticky-price">{{ $currencyPrefix }}{{ number_format($displayPrice, 0) }}</span>
            </div>
            <div class="bb-mobile-sticky-actions">
                <button type="button" class="bb-mobile-sticky-btn-cart" onclick="document.querySelector('.js-add-to-cart')?.click()" aria-label="ব্যাগে নিন">
                    <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    </svg>
                    <span>ব্যাগ</span>
                </button>
                <button type="button" class="bb-mobile-sticky-btn-buy" onclick="document.querySelector('.js-buy-now-form button, .bb-btn-buy-now')?.click()" aria-label="{{ $isPreOrder ? 'প্রি-অর্ডার' : 'অর্ডার করুন' }}">
                    <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                    <span>{{ $isPreOrder ? 'প্রি-অর্ডার' : 'অর্ডার করুন' }}</span>
                </button>
            </div>
        </div>
    @endif

    @include('products._look-inside-modal')

    @vite('resources/js/storefront/product-show.js')
</x-layouts.app>

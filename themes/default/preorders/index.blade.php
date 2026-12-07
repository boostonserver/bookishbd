<x-layouts.app>
    <main class="flex-1 px-4 py-8 sm:px-6 md:px-12">
        <div class="mx-auto max-w-[1250px]">
            <!-- Header Hero Banner -->
            <header class="bb-preorder-hero-banner">
                <span class="bb-preorder-hero-tag inline-flex items-center gap-1.5">
                    <svg class="h-3.5 w-3.5 text-[#181512]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
                    <span>স্পেশাল বুকিং</span>
                </span>
                <h1 class="bb-preorder-hero-title">
                    প্রি-অর্ডার বইসমূহ
                </h1>
                <p class="bb-preorder-hero-desc">
                    প্রকাশের আগেই আপনার কাঙ্ক্ষিত কপি সংরক্ষণ করুন আকর্ষণীয় মূল্যে ও নিশ্চিত ডেলিভারি সুবিধায়।
                </p>
            </header>

            @if ($products->count() > 0)
                <section class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-4 xl:grid-cols-5" style="column-gap: 16px; row-gap: 28px;">
                    @foreach ($products as $product)
                        @php
                            $preOrder = $product->preOrderConfiguration;
                            $cardImage = $product->primaryImage;
                            $rawPath = $cardImage?->path ?: ($cardImage?->url ?: null);
                            $cardImageUrl = $rawPath
                                ? image_thumb($rawPath, 320, 426, 82, 'webp')
                                : asset('images/fallback-book.webp');
                            $cardCurrency = strtoupper((string) $product->currency);
                            $cardPrefix = $cardCurrency === 'BDT' ? '৳ ' : $cardCurrency.' ';
                            $hasDiscount = $product->compare_at_price && (float) $product->compare_at_price > (float) $product->price;
                            $discountPercent = $hasDiscount
                                ? (int) round((1 - (float) $product->price / (float) $product->compare_at_price) * 100)
                                : 0;
                            $author = $product->authors->first();
                        @endphp

                        <article class="bb-book-card group">
                            <!-- Cover Wrap -->
                            <div class="bb-book-cover-wrap">
                                <a href="{{ route('products.show', $product->slug) }}" class="bb-book-cover-link">
                                    <img
                                        src="{{ $cardImageUrl }}"
                                        alt="{{ $cardImage?->alt_text ?: $product->name }}"
                                        class="bb-book-cover-img"
                                        loading="lazy"
                                        width="220"
                                        height="293">
                                </a>

                                <!-- Pre-order badge -->
                                <span class="bb-badge-preorder inline-flex items-center gap-1">
                                    <svg class="h-3 w-3 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
                                    <span>প্রি-অর্ডার</span>
                                </span>

                                @if ($hasDiscount)
                                    <span class="bb-badge-sale" style="top: 8px; right: 8px; left: auto;">-{{ $discountPercent }}%</span>
                                @endif

                                <!-- Quick Order Overlay -->
                                <a href="{{ route('products.show', $product->slug) }}" class="bb-book-quick-look" title="প্রি-অর্ডার করুন">
                                    <span class="bb-book-quick-look-btn">
                                        <svg class="h-3.5 w-3.5 text-current inline-block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
                                        <span>প্রি-অর্ডার করুন</span>
                                    </span>
                                </a>
                            </div>

                            <!-- Body -->
                            <div class="bb-book-body">
                                <h3 class="bb-book-title">
                                    <a href="{{ route('products.show', $product->slug) }}" title="{{ $product->name }}">
                                        {{ $product->name }}
                                    </a>
                                </h3>

                                <div class="bb-book-meta">
                                    {{ $author ? ($author->name_bn ?: $author->name) : (optional($product->categories->first())->name ?? 'Granthobazar') }}
                                </div>

                                @if($preOrder?->expected_release_at)
                                    <div class="bb-preorder-release-pill inline-flex items-center gap-1" title="সম্ভাব্য প্রকাশের তারিখ">
                                        <svg class="h-3 w-3 text-[#C9A84C]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                                        <span>প্রকাশ: {{ $preOrder->expected_release_at->format('d M Y') }}</span>
                                    </div>
                                @else
                                    <div class="bb-preorder-release-pill inline-flex items-center gap-1">
                                        <svg class="h-3 w-3 text-[#C9A84C]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
                                        <span>দ্রুত আসছে</span>
                                    </div>
                                @endif

                                <div class="bb-book-footer">
                                    <div class="bb-book-price-block">
                                        <span class="bb-book-price">
                                            {{ $cardPrefix }}{{ number_format((float) $product->price, 0) }}
                                        </span>
                                        @if ($hasDiscount)
                                            <span class="bb-book-compare-price">
                                                {{ $cardPrefix }}{{ number_format((float) $product->compare_at_price, 0) }}
                                            </span>
                                        @endif
                                    </div>

                                    <a href="{{ route('products.show', $product->slug) }}" class="bb-preorder-btn-card">
                                        <span>প্রি-অর্ডার</span>
                                        <span style="font-size: 10px;">→</span>
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </section>

                @if ($products->hasPages())
                    <div class="mt-8 rounded-2xl border border-[#EBE1CF] bg-white p-3.5 shadow-xs">
                        {{ $products->onEachSide(1)->links('components.pagination') }}
                    </div>
                @endif
            @else
                <section style="background: #FFFFFF; border: 1px solid #EBE4D8; border-radius: 20px; padding: 60px 20px; text-align: center; box-shadow: 0 4px 20px rgba(0,0,0,0.03);">
                    <div style="max-width: 400px; margin: 0 auto; display: flex; flex-direction: column; align-items: center; gap: 12px;">
                        <div class="flex h-14 w-14 items-center justify-center rounded-full bg-[#FAF5EA] text-[#C9A84C]">
                            <svg class="h-7 w-7 text-[#C9A84C]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
                        </div>
                        <h2 style="font-family: 'Hind Siliguri', sans-serif; font-size: 20px; font-weight: 700; color: #181512;">বর্তমানে কোনো সক্রিয় প্রি-অর্ডার নেই</h2>
                        <p style="font-family: 'Hind Siliguri', sans-serif; font-size: 14px; color: #7D7263; line-height: 1.6;">
                            নতুন বইয়ের প্রি-অর্ডার চালু হলে এখানে স্বয়ংক্রিয়ভাবে দেখা যাবে।
                        </p>
                        <a href="{{ route('categories.index') }}" style="display: inline-flex; align-items: center; gap: 6px; margin-top: 8px; padding: 8px 18px; border-radius: 9999px; background: #FAF5EA; border: 1px solid #C9A84C; color: #181512; font-family: 'Hind Siliguri', sans-serif; font-size: 13.5px; font-weight: 700; text-decoration: none;">
                            <span>সকল বই দেখুন</span>
                            <span>→</span>
                        </a>
                    </div>
                </section>
            @endif
        </div>
    </main>
</x-layouts.app>

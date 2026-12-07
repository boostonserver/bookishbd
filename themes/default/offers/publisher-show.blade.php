<x-layouts.app
    title="{{ $offer->name }} ({{ $publisher ? $publisher->name : '' }}) — গ্রন্থবাজার"
    description="{{ $offer->description ?: ($publisher ? $publisher->name . '-এর সকল ইন-স্টক বইয়ের ওপর বিশেষ ছাড়।' : 'বিশেষ অফার') }}">
    <main class="flex-1 pb-16">
        <!-- Hero Header -->
        <section class="px-6 py-8 md:px-12 md:py-10">
            <div class="relative mx-auto max-w-[1250px] overflow-hidden rounded-[2rem] border-2 border-gold bg-[#17130D] p-6 text-white shadow-2xl md:p-10">
                <div class="absolute -right-20 -top-24 h-72 w-72 rounded-full border border-gold/25"></div>
                <div class="absolute -bottom-32 right-20 h-80 w-80 rounded-full bg-gold/10 blur-3xl"></div>

                <div class="relative z-10 flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
                    <div class="flex items-center gap-5">
                        <div class="flex h-20 w-20 shrink-0 items-center justify-center rounded-2xl border-2 border-gold/40 bg-[#FAF5EA] p-2 shadow-inner">
                            @if ($publisher && ($publisher->photo_url || $publisher->photo))
                                <img src="{{ $publisher->photo_url ?: asset('storage/' . $publisher->photo) }}" alt="{{ $publisher->name }}" class="max-h-full max-w-full object-contain">
                            @else
                                <span class="font-sans text-3xl font-bold text-gold">
                                    {{ mb_substr($publisher ? $publisher->name : $offer->name, 0, 1) }}
                                </span>
                            @endif
                        </div>

                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <a href="{{ route('offers.publishers') }}" class="text-xs font-bold text-[#E8C96A] hover:underline">
                                    ← সকল প্রকাশনী অফার
                                </a>
                                <span class="text-white/40">•</span>
                                <span class="inline-flex items-center gap-1 rounded-full bg-red-600 px-3 py-0.5 text-xs font-extrabold text-white">
                                    @php
                                        $discountBadge = match($offer->discount_method->value) {
                                            'percentage' => ((float)$offer->discount_value == (int)$offer->discount_value ? (int)$offer->discount_value : number_format((float)$offer->discount_value, 1)) . '% ছাড়',
                                            'fixed_amount' => '৳ ' . number_format((float)$offer->discount_value, 0) . ' ছাড়',
                                            default => 'বিশেষ মূল্য',
                                        };
                                    @endphp
                                    <i class="fas fa-bolt text-[10px]"></i>
                                    {{ $discountBadge }}
                                </span>
                            </div>

                            <h1 class="mt-2 font-display text-2xl font-bold md:text-4xl">
                                {{ $publisher ? $publisher->name : $offer->name }}
                            </h1>

                            <p class="mt-1 text-xs text-white/70 md:text-sm">
                                {{ $offer->name }} — মোট <strong class="text-[#E8C96A]">{{ number_format($totalEligible) }}</strong> টি বই অফারের অন্তর্ভুক্ত
                            </p>
                        </div>
                    </div>

                    @if ($offer->custom_delivery_charge !== null)
                        <div class="rounded-2xl border border-gold/40 bg-gold/10 px-5 py-3 text-center backdrop-blur-sm">
                            <span class="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-[#E8C96A]">
                                <i class="fas fa-truck"></i>
                                স্পেশাল ডেলিভারি সুবিধা
                            </span>
                            <span class="mt-1 block font-mono text-xl font-extrabold text-white">
                                {{ (float)$offer->custom_delivery_charge == 0 ? 'সম্পূর্ণ ফ্রি ডেলিভারি!' : 'মাত্র ৳ ' . number_format((float)$offer->custom_delivery_charge, 0) }}
                            </span>
                        </div>
                    @endif
                </div>
            </div>
        </section>

        <!-- Catalog Section with Category & Price Filters -->
        <section class="px-6 md:px-12">
            <div class="mx-auto max-w-[1250px]">
                <!-- Filter Bar (Categories + Price Range) -->
                <div class="mb-8 rounded-2xl border border-gold/30 bg-white p-5 shadow-sm">
                    <div class="flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">
                        <!-- Category Filter Chips -->
                        <div class="flex-1">
                            <span class="block text-xs font-extrabold text-[#8C7E6D] uppercase tracking-wider mb-2.5">
                                <i class="fas fa-filter text-gold mr-1"></i> বিষয় / ক্যাটাগরি ফিল্টার:
                            </span>
                            <div class="flex flex-wrap gap-2">
                                <a href="{{ route('offers.publishers.show', array_merge(['offer' => $offer->slug], array_filter(['min_price' => $filters['min_price'] ?? null, 'max_price' => $filters['max_price'] ?? null]))) }}"
                                    class="rounded-full px-3.5 py-1.5 text-xs font-bold transition {{ empty($filters['category']) ? 'bg-[#181512] text-[#FAF5EA] shadow-sm' : 'border border-[#EBE5D8] bg-[#FAF5EA] text-[#4A4033] hover:border-gold hover:text-gold' }}">
                                    সকল বই ({{ $totalEligible }})
                                </a>

                                @foreach ($categories as $cat)
                                    @php
                                        $isActiveCat = ($filters['category'] ?? '') === $cat->slug || ($filters['category'] ?? '') == (string)$cat->id;
                                    @endphp
                                    <a href="{{ route('offers.publishers.show', array_merge(['offer' => $offer->slug, 'category' => $cat->slug], array_filter(['min_price' => $filters['min_price'] ?? null, 'max_price' => $filters['max_price'] ?? null]))) }}"
                                        class="rounded-full px-3.5 py-1.5 text-xs font-bold transition {{ $isActiveCat ? 'bg-[#181512] text-[#FAF5EA] shadow-sm' : 'border border-[#EBE5D8] bg-[#FAF5EA] text-[#4A4033] hover:border-gold hover:text-gold' }}">
                                        {{ $cat->name }}
                                    </a>
                                @endforeach
                            </div>
                        </div>

                        <!-- Price Range Filter Form -->
                        <div class="border-t lg:border-t-0 lg:border-l border-[#EBE5D8] pt-4 lg:pt-0 lg:pl-6">
                            <span class="block text-xs font-extrabold text-[#8C7E6D] uppercase tracking-wider mb-2">
                                <i class="fas fa-tag text-gold mr-1"></i> প্রাইস রেঞ্জ (টাকা):
                            </span>
                            <form method="GET" action="{{ route('offers.publishers.show', $offer->slug) }}" class="flex items-center gap-2 flex-wrap">
                                @if(!empty($filters['category']))
                                    <input type="hidden" name="category" value="{{ $filters['category'] }}">
                                @endif
                                <input type="number" name="min_price" value="{{ $filters['min_price'] ?? '' }}" placeholder="Min ৳"
                                    class="w-20 rounded-lg border border-[#EBE5D8] bg-[#FAF5EA] px-2.5 py-1.5 text-xs font-semibold text-[#181512] focus:border-gold focus:outline-none">
                                <span class="text-xs text-[#8C7E6D]">-</span>
                                <input type="number" name="max_price" value="{{ $filters['max_price'] ?? '' }}" placeholder="Max ৳"
                                    class="w-20 rounded-lg border border-[#EBE5D8] bg-[#FAF5EA] px-2.5 py-1.5 text-xs font-semibold text-[#181512] focus:border-gold focus:outline-none">
                                <button type="submit" class="rounded-lg bg-gold px-3.5 py-1.5 text-xs font-bold text-[#181512] hover:brightness-105 transition shadow-sm">
                                    ফিল্টার
                                </button>
                                @if(!empty($filters['min_price']) || !empty($filters['max_price']) || !empty($filters['category']))
                                    <a href="{{ route('offers.publishers.show', $offer->slug) }}" class="text-xs font-bold text-red-600 hover:underline ml-1">
                                        রিসেট
                                    </a>
                                @endif
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Book Cards Grid -->
                @if ($products->isEmpty())
                    <div class="rounded-3xl border border-dashed border-gold/40 bg-white/70 p-12 text-center">
                        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-gold/15 text-2xl text-gold">
                            <i class="fas fa-search"></i>
                        </div>
                        <h3 class="mt-5 font-display text-xl font-bold text-brown">
                            নির্বাচিত ফিল্টারে কোনো বই পাওয়া যায়নি
                        </h3>
                        <p class="mt-2 text-sm text-brown/70">
                            অনুগ্রহ করে ক্যাটাগরি বা প্রাইস রেঞ্জ পরিবর্তন করে চেষ্টা করুন।
                        </p>
                        <a href="{{ route('offers.publishers.show', $offer->slug) }}"
                            class="mt-6 inline-flex items-center gap-2 rounded-full bg-gold px-6 py-2.5 text-xs font-extrabold text-[#17130D] transition hover:brightness-105">
                            সকল বই দেখুন
                        </a>
                    </div>
                @else
                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5" style="column-gap: 16px; row-gap: 28px;">
                        @foreach ($products as $product)
                            @include('components._product-card', [
                                'product' => $product,
                                'quote' => $productQuotes->get($product->getKey()),
                                'offer' => $offer,
                            ])
                        @endforeach
                    </div>

                    @if ($products->hasPages())
                        <div class="mt-8 rounded-2xl border border-[#EBE1CF] bg-white p-3.5 shadow-xs">
                            {{ $products->onEachSide(1)->links('components.pagination') }}
                        </div>
                    @endif
                @endif
            </div>
        </section>
    </main>
</x-layouts.app>

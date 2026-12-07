<x-layouts.app
    title="বিশেষ ছাড় ও কম্বো অফার"
    description="Granthobazar-এর সক্রিয় বিশেষ ছাড়, বইয়ের অফার এবং সাশ্রয়ী কম্বো প্যাকেজ দেখুন।">
    <main class="flex-1 pb-16">
        <section class="px-6 py-8 md:px-12 md:py-12">
            <div class="relative mx-auto max-w-[1250px] overflow-hidden rounded-[2rem] border-2 border-gold bg-[#17130D] px-6 py-10 text-white shadow-2xl md:px-12 md:py-14">
                <div class="absolute -right-20 -top-24 h-72 w-72 rounded-full border border-gold/25"></div>
                <div class="absolute -bottom-32 right-20 h-80 w-80 rounded-full bg-gold/10 blur-3xl"></div>

                <div class="relative z-10 grid gap-8 lg:grid-cols-[1fr_auto] lg:items-end">
                    <div class="max-w-3xl">
                        <span class="inline-flex items-center gap-2 rounded-full border border-gold/30 bg-gold/10 px-4 py-2 text-[10px] font-extrabold uppercase tracking-[0.18em] text-[#E8C96A]">
                            <span aria-hidden="true">%</span>
                            Active promotions
                        </span>

                        <h1 class="mt-5 font-display text-3xl font-bold leading-tight md:text-5xl">
                            বিশেষ ছাড় ও
                            <span class="text-[#E8C96A]">কম্বো অফার</span>
                        </h1>

                        <p class="mt-4 max-w-2xl text-sm leading-7 text-white/70 md:text-base">
                            চলমান ক্যাম্পেইন, নির্ধারিত সময়ের ছাড় এবং মূল্যসাশ্রয়ী কম্বো এক জায়গায়।
                            প্রতিটি মূল্য সার্ভার থেকে যাচাই করা এবং অফারের শর্ত অনুযায়ী গণনা করা হয়।
                        </p>
                    </div>

                    <div class="rounded-2xl border border-white/10 bg-white/5 px-5 py-4 text-center backdrop-blur-sm">
                        <span class="block font-mono text-3xl font-extrabold text-[#E8C96A]">
                            {{ number_format($offers->total()) }}
                        </span>
                        <span class="mt-1 block text-[10px] font-bold uppercase tracking-wider text-white/60">
                            সক্রিয় অফার
                        </span>
                    </div>
                </div>
            </div>
        </section>

        <section class="px-3 sm:px-6 md:px-12">
            <div class="mx-auto max-w-[1250px]">
                <div class="mb-8 flex flex-col gap-4 border-b border-gold/40 pb-5 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <span class="text-[10px] font-extrabold uppercase tracking-[0.16em] text-gold">
                            অফার ক্যাটালগ
                        </span>
                        <h2 class="mt-1 font-display text-2xl font-bold text-brown">
                            আপনার জন্য সেরা সাশ্রয়
                        </h2>
                    </div>

                    <div class="flex flex-wrap gap-2" aria-label="Offer filters">
                        <a
                            href="{{ route('offers.index', ['per_page' => $perPage]) }}"
                            class="rounded-full px-4 py-2 text-[11px] font-extrabold transition {{ $selectedKind === null ? 'bg-[#17130D] text-[#E8C96A] shadow-md' : 'border border-gold/50 bg-white text-brown hover:border-gold hover:text-gold' }}">
                            সব অফার
                        </a>

                        <a
                            href="{{ route('offers.index', ['kind' => 'special_discount', 'per_page' => $perPage]) }}"
                            class="rounded-full px-4 py-2 text-[11px] font-extrabold transition {{ $selectedKind?->value === 'special_discount' ? 'bg-[#17130D] text-[#E8C96A] shadow-md' : 'border border-gold/50 bg-white text-brown hover:border-gold hover:text-gold' }}">
                            বিশেষ ছাড়
                        </a>

                        <a
                            href="{{ route('offers.index', ['kind' => 'combo', 'per_page' => $perPage]) }}"
                            class="rounded-full px-4 py-2 text-[11px] font-extrabold transition {{ $selectedKind?->value === 'combo' ? 'bg-[#17130D] text-[#E8C96A] shadow-md' : 'border border-gold/50 bg-white text-brown hover:border-gold hover:text-gold' }}">
                            কম্বো অফার
                        </a>

                        <a
                            href="{{ route('offers.publishers') }}"
                            class="inline-flex items-center gap-1.5 rounded-full px-4 py-2 text-[11px] font-extrabold transition border border-gold/50 bg-white text-brown hover:border-gold hover:text-gold">
                            <svg class="h-3.5 w-3.5 text-[#8C6314]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
                            <span>প্রকাশনীভিত্তিক অফার</span>
                        </a>
                    </div>
                </div>

                @if ($offers->count())
                    @if ($selectedKind?->value === 'special_discount')
                        <div class="space-y-10">
                            @foreach ($offers as $offerData)
                                @php
                                    $offer = $offerData->offer;
                                    $products = $offerData->products;
                                @endphp
                                <section class="rounded-2xl sm:rounded-3xl border border-[#E5D5B8] bg-[#FAF5EA]/40 p-3.5 sm:p-6 md:p-8 shadow-xs">
                                    <!-- Campaign Header -->
                                    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between border-b border-[#E5D5B8]/80 pb-5">
                                        <div>
                                            <div class="flex flex-wrap items-center gap-2 mb-2">
                                                <span class="inline-flex items-center gap-1 rounded-full bg-red-600 px-3 py-0.5 text-xs font-extrabold text-white shadow-sm">
                                                    <i class="fas fa-bolt text-[10px]"></i>
                                                    {{ $offerData->badge() }}
                                                </span>
                                                <span class="text-xs font-bold text-[#8C7E6D]">•</span>
                                                <span class="text-xs font-bold text-[#6B5E4D]">
                                                    {{ $offerData->productCountLabel() }}
                                                </span>
                                                @if ($offer->ends_at)
                                                    <span class="text-xs font-bold text-[#8C7E6D]">•</span>
                                                    <span class="text-xs font-semibold text-amber-800">
                                                        <i class="far fa-clock mr-1"></i>{{ $offerData->availabilityLabel() }}
                                                    </span>
                                                @endif
                                            </div>

                                            <h2 class="font-display text-2xl md:text-3xl font-bold text-[#181512]">
                                                {{ $offer->name }}
                                            </h2>

                                            @if (filled($offer->description))
                                                <p class="mt-1 text-xs text-[#6B5E4D] max-w-2xl">
                                                    {{ $offer->description }}
                                                </p>
                                            @endif
                                        </div>

                                        @if ($offerData->eligibleProductCount > count($products))
                                            <a href="{{ route('offers.show', $offer->slug) }}"
                                                class="inline-flex items-center gap-2 rounded-xl bg-[#181512] px-5 py-2.5 text-xs font-extrabold text-[#FAF5EA] transition hover:bg-gold hover:text-[#181512] shadow-sm shrink-0">
                                                <span>সকল বই দেখুন ({{ number_format($offerData->eligibleProductCount) }}টি)</span>
                                                <span aria-hidden="true">→</span>
                                            </a>
                                        @endif
                                    </div>

                                    <!-- Single Book Cards Grid -->
                                    <div class="mt-5 sm:mt-6 grid grid-cols-2 gap-2.5 sm:gap-4 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6">
                                        @foreach ($products as $product)
                                            @include('components._product-card', [
                                                'product' => $product,
                                                'quote' => $offerData->productQuotes->get($product->getKey()),
                                                'offer' => $offer,
                                            ])
                                        @endforeach
                                    </div>
                                </section>
                            @endforeach
                        </div>
                    @else
                        @php
                            $comboOffers = $offers->filter(fn($o) => $o->isCombo());
                            $campaignOffers = $offers->filter(fn($o) => ! $o->isCombo());
                        @endphp

                        @if ($comboOffers->isNotEmpty() && $campaignOffers->isNotEmpty())
                            <!-- Mega Combo Packages Group -->
                            <div class="mb-12 space-y-5">
                                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-gold/40 pb-3">
                                    <div class="flex items-center gap-2">
                                        <svg class="h-5 w-5 shrink-0 text-amber-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M8.5 14.5A2.5 2.5 0 0 0 11 12c0-1.38-.5-2-1-3-1.072-2.143-.224-4.054 2-6 .5 2.5 2 4.9 4 6.5 2 1.6 3 3.5 3 5.5a7 7 0 1 1-14 0c0-1.153.433-2.294 1-3a2.5 2.5 0 0 0 2.5 2.5z"/></svg>
                                        <h3 class="font-display text-lg sm:text-xl font-bold text-brown">মেগা কম্বো প্যাকেজসমূহ</h3>
                                    </div>
                                    <span class="whitespace-nowrap shrink-0 rounded-full bg-amber-100 px-3 py-0.5 text-xs font-bold text-amber-900 border border-amber-200">
                                        {{ $comboOffers->count() }}টি সাশ্রয়ী কম্বো সেট
                                    </span>
                                </div>
                                <div class="bb-combos-grid">
                                    @foreach ($comboOffers as $offerData)
                                        @include('offers.partials.card', ['offerData' => $offerData])
                                    @endforeach
                                </div>
                            </div>

                            <!-- Special Discount & Publisher Campaigns Group -->
                            <div class="space-y-5">
                                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-gold/40 pb-3">
                                    <div class="flex items-center gap-2">
                                        <svg class="h-5 w-5 shrink-0 text-amber-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><circle cx="7" cy="7" r="1.5" fill="currentColor"/></svg>
                                        <h3 class="font-display text-lg sm:text-xl font-bold text-brown">চলমান বিশেষ ছাড় ও ক্যাম্পেইনসমূহ</h3>
                                    </div>
                                    <span class="whitespace-nowrap shrink-0 rounded-full bg-emerald-100 px-3 py-0.5 text-xs font-bold text-emerald-900 border border-emerald-200">
                                        {{ $campaignOffers->count() }}টি ক্যাম্পেইন
                                    </span>
                                </div>
                                <div class="bb-combos-grid">
                                    @foreach ($campaignOffers as $offerData)
                                        @include('offers.partials.card', ['offerData' => $offerData])
                                    @endforeach
                                </div>
                            </div>
                        @else
                            <div class="bb-combos-grid">
                                @foreach ($offers as $offerData)
                                    @include('offers.partials.card', ['offerData' => $offerData])
                                @endforeach
                            </div>
                        @endif
                    @endif

                    @if ($offers->hasPages())
                        <div class="mt-8 rounded-2xl border border-[#EBE1CF] bg-white p-3.5 shadow-xs">
                            {{ $offers->links('components.pagination') }}
                        </div>
                    @endif
                @else
                    <div class="rounded-3xl border-2 border-dashed border-gold/60 bg-white px-6 py-16 text-center shadow-sm">
                        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-royalGold text-3xl" aria-hidden="true">
                            %
                        </div>
                        <h2 class="mt-5 font-display text-xl font-bold text-brown">
                            বর্তমানে কোনো সক্রিয় অফার নেই
                        </h2>
                        <p class="mx-auto mt-2 max-w-lg text-sm leading-6 text-gray-500">
                            নতুন ছাড় ও কম্বো চালু হলে এখানে দেখা যাবে। এর মধ্যে আমাদের সর্বশেষ পণ্যগুলো দেখতে পারেন।
                        </p>
                        <a
                            href="{{ route('categories.index') }}"
                            class="mt-6 inline-flex rounded-xl bg-gradient-to-r from-gold to-[#E8C96A] px-6 py-3 text-xs font-extrabold text-[#12100E] shadow-md transition hover:brightness-105">
                            পণ্য দেখুন
                        </a>
                    </div>
                @endif
            </div>
        </section>
    </main>
</x-layouts.app>

<x-layouts.app
    title="প্রকাশনীভিত্তিক মেগা অফার — গ্রন্থবাজার"
    description="বাংলাদেশের শীর্ষস্থানীয় প্রকাশনীসমূহের সকল ইন-স্টক বইয়ের ওপর আকর্ষণীয় বিশেষ মূল্যছাড়।">
    <main class="flex-1 pb-16">
        <!-- Hero Header -->
        <section class="px-6 py-8 md:px-12 md:py-12">
            <div class="relative mx-auto max-w-[1250px] overflow-hidden rounded-[2rem] border-2 border-gold bg-[#17130D] px-6 py-10 text-white shadow-2xl md:px-12 md:py-14">
                <div class="absolute -right-20 -top-24 h-72 w-72 rounded-full border border-gold/25"></div>
                <div class="absolute -bottom-32 right-20 h-80 w-80 rounded-full bg-gold/10 blur-3xl"></div>

                <div class="relative z-10 grid gap-8 lg:grid-cols-[1fr_auto] lg:items-end">
                    <div class="max-w-3xl">
                        <span class="inline-flex items-center gap-2 rounded-full border border-gold/30 bg-gold/10 px-4 py-2 text-[10px] font-extrabold uppercase tracking-[0.18em] text-[#E8C96A]">
                            <i class="fas fa-book-open"></i>
                            Publisher Mega Offers
                        </span>

                        <h1 class="mt-5 font-display text-3xl font-bold leading-tight md:text-5xl">
                            প্রকাশনীভিত্তিক <span class="text-[#E8C96A]">মেগা অফার</span>
                        </h1>

                        <p class="mt-4 max-w-2xl text-sm leading-7 text-white/70 md:text-base">
                            আপনার পছন্দের প্রকাশনীর সকল ইন-স্টক বইয়ের ওপর বিশেষ ছাড় উপভোগ করুন। 
                            যেকোনো প্রকাশনীর কার্ডে ক্লিক করে তাদের অফারভুক্ত সকল বই একসাথে দেখুন।
                        </p>
                    </div>

                    <div class="rounded-2xl border border-white/10 bg-white/5 px-6 py-4 text-center backdrop-blur-sm">
                        <span class="block font-mono text-3xl font-extrabold text-[#E8C96A]">
                            {{ number_format($offers->total()) }}
                        </span>
                        <span class="mt-1 block text-[10px] font-bold uppercase tracking-wider text-white/60">
                            চলমান প্রকাশনী অফার
                        </span>
                    </div>
                </div>
            </div>
        </section>

        <!-- Publisher Cards Grid -->
        <section class="px-6 md:px-12">
            <div class="mx-auto max-w-[1250px]">
                <div class="mb-8 flex flex-col gap-4 border-b border-gold/40 pb-5 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <span class="text-[10px] font-extrabold uppercase tracking-[0.16em] text-gold">
                            শীর্ষ প্রকাশনীসমূহ
                        </span>
                        <h2 class="mt-1 font-display text-2xl font-bold text-brown">
                            সকল প্রকাশনী অফার তালিকা
                        </h2>
                    </div>

                    <div class="flex flex-wrap gap-2">
                        <a href="{{ route('offers.index') }}"
                            class="rounded-full border border-gold/50 bg-white px-4 py-2 text-[11px] font-extrabold text-brown transition hover:border-gold hover:text-gold">
                            ← সকল অফার
                        </a>
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-[#17130D] px-4 py-2 text-[11px] font-extrabold text-[#E8C96A] shadow-md">
                            <svg class="h-3.5 w-3.5 text-[#E8C96A]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
                            <span>প্রকাশনীভিত্তিক অফার</span>
                        </span>
                    </div>
                </div>

                @if ($offers->isEmpty())
                    <div class="rounded-3xl border border-dashed border-gold/40 bg-white/70 p-12 text-center">
                        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-gold/15 text-2xl text-gold">
                            <i class="fas fa-book-open"></i>
                        </div>
                        <h3 class="mt-5 font-display text-xl font-bold text-brown">
                            বর্তমানে কোনো প্রকাশনী অফার চলমান নেই
                        </h3>
                        <p class="mt-2 text-sm text-brown/70">
                            আমাদের অন্যান্য বিশেষ ছাড় ও আকর্ষণীয় কম্বো অফারগুলো ঘুরে দেখতে পারেন।
                        </p>
                        <a href="{{ route('offers.index') }}"
                            class="mt-6 inline-flex items-center gap-2 rounded-full bg-gold px-6 py-3 text-xs font-extrabold text-[#17130D] transition hover:brightness-105">
                            অন্যান্য অফার দেখুন
                            <span aria-hidden="true">→</span>
                        </a>
                    </div>
                @else
                    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                        @foreach ($offers as $offerData)
                            @php
                                $offer = $offerData->offer;
                                $publisher = $offer->publisher;
                                $discountBadge = match($offer->discount_method->value) {
                                    'percentage' => ((float)$offer->discount_value == (int)$offer->discount_value ? (int)$offer->discount_value : number_format((float)$offer->discount_value, 1)) . '% ছাড়',
                                    'fixed_amount' => '৳ ' . number_format((float)$offer->discount_value, 0) . ' ছাড়',
                                    default => 'বিশেষ মূল্য',
                                };
                            @endphp

                            <article class="group relative flex flex-col justify-between overflow-hidden rounded-2xl border border-gold/30 bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-gold hover:shadow-xl">
                                <!-- Top: Discount Badge -->
                                <div class="flex items-start justify-between gap-3">
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-red-600 px-3 py-1 text-xs font-extrabold text-white shadow-sm">
                                        <i class="fas fa-bolt text-[10px]"></i>
                                        {{ $discountBadge }}
                                    </span>

                                    @if ($offer->custom_delivery_charge !== null)
                                        <span class="inline-flex items-center gap-1 rounded-full bg-[#FAF5EA] border border-[#E5D5B8] px-2.5 py-0.5 text-[11px] font-bold text-[#9A7318]">
                                            <i class="fas fa-truck text-[9px]"></i>
                                            {{ (float)$offer->custom_delivery_charge == 0 ? 'ফ্রি ডেলিভারি' : 'ডেলিভারি ৳' . number_format((float)$offer->custom_delivery_charge, 0) }}
                                        </span>
                                    @endif
                                </div>

                                <!-- Middle: Publisher Info -->
                                <div class="my-5 flex flex-col items-center text-center">
                                    <div class="relative flex h-20 w-20 items-center justify-center rounded-2xl border-2 border-gold/30 bg-[#FAF5EA] p-2 text-center shadow-inner transition group-hover:border-gold">
                                        @if ($publisher && ($publisher->photo_url || $publisher->photo))
                                            <img src="{{ $publisher->photo_url ?: asset('storage/' . $publisher->photo) }}" alt="{{ $publisher->name }}" class="max-h-full max-w-full object-contain">
                                        @else
                                            <span class="font-sans text-3xl font-bold text-gold">
                                                {{ mb_substr($publisher ? $publisher->name : $offer->name, 0, 1) }}
                                            </span>
                                        @endif
                                    </div>

                                    <h3 class="mt-4 font-display text-lg font-bold text-[#181512] group-hover:text-gold transition">
                                        {{ $publisher ? $publisher->name : $offer->name }}
                                    </h3>

                                    <p class="mt-1 text-xs font-semibold text-[#8C7E6D]">
                                        {{ $offer->name }}
                                    </p>

                                    <!-- Total Books in Offer -->
                                    <div class="mt-4 inline-flex items-center gap-2 rounded-xl bg-[#FAF5EA] border border-[#EBE5D8] px-4 py-1.5 text-xs font-bold text-[#4A4033]">
                                        <i class="fas fa-books text-gold"></i>
                                        <span>অফারভুক্ত বই: <strong class="text-[#181512] font-mono text-sm">{{ number_format($offerData->eligibleProductCount) }}</strong> টি</span>
                                    </div>
                                </div>

                                <!-- Bottom: Button -->
                                <div class="pt-3 border-t border-[#F0EBE0]">
                                    <a href="{{ route('offers.publishers.show', $offer->slug) }}"
                                        class="flex w-full items-center justify-center gap-2 rounded-xl bg-[#181512] py-2.5 text-xs font-extrabold text-[#FAF5EA] transition hover:bg-gold hover:text-[#181512] shadow-sm">
                                        <span>অফারের সকল বই দেখুন</span>
                                        <span aria-hidden="true">→</span>
                                    </a>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    @if ($offers->hasPages())
                        <div class="mt-8 rounded-2xl border border-[#EBE1CF] bg-white p-3.5 shadow-xs">
                            {{ $offers->onEachSide(1)->links('components.pagination') }}
                        </div>
                    @endif
                @endif
            </div>
        </section>
    </main>
</x-layouts.app>

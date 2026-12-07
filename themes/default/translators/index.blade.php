<x-layouts.app>
    <main class="flex-1 max-w-[1250px] mx-auto px-6 md:px-12 py-8 space-y-6 w-full">
        <!-- Breadcrumbs -->
        <nav class="flex items-center space-x-2 text-xs font-medium text-gray-500 mb-2" aria-label="Breadcrumb">
            <a href="{{ route('index') }}" class="hover:text-[#9A7318] transition-colors" style="text-decoration: none;">হোম</a>
            <span class="text-gray-400">/</span>
            <span class="font-bold text-[#181512]">অনুবাদক তালিকা</span>
        </nav>

        <!-- Section Header -->
        <div class="bb-section-header">
            <div class="flex items-center gap-3">
                <h1 class="bb-section-title" style="margin-bottom: 0;">
                    জনপ্রিয় ও বিশিষ্ট অনুবাদকবৃন্দ
                </h1>
                <span class="hidden sm:inline-block text-[11px] font-bold text-[#8A6315] bg-[#FAF5EA] border border-[#E6D7B8] px-3 py-0.5 rounded-full">
                    মোট {{ $translators->total() ?? count($translators) }} জন অনুবাদক
                </span>
            </div>

            <!-- Search Form -->
            <form method="GET" action="{{ route('translators.index') }}" class="w-full sm:w-72">
                <div class="relative">
                    <input type="text" name="search" value="{{ $search ?? '' }}"
                        placeholder="অনুবাদকের নাম খুঁজুন..."
                        class="w-full bg-[#FAF5EA] border border-[#E6D7B8] rounded-full py-1.5 pl-4 pr-10 text-xs text-[#181512] placeholder-gray-400 focus:outline-none focus:border-[#C9A84C] focus:bg-white transition-all shadow-xs">
                    <button type="submit" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-[#9A7318]" aria-label="খুঁজুন">
                        <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </button>
                </div>
            </form>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
            @forelse ($translators as $translator)
                <a href="{{ route('authors.show', ['author' => $translator->slug]) }}"
                    class="bb-author-card group">
                    <div class="bb-author-avatar-wrap">
                        @if ($translator->photo_url)
                            <img src="{{ $translator->photo_url }}" alt="{{ $translator->name_bn ?: $translator->name }}"
                                class="bb-author-avatar-img" loading="lazy">
                        @else
                            <span class="bb-author-initial">
                                {{ mb_substr($translator->name_bn ?: $translator->name, 0, 1) }}
                            </span>
                        @endif
                    </div>

                    <h2 class="bb-author-name">{{ $translator->name_bn ?: $translator->name }}</h2>

                    <span class="bb-author-badge">
                        <svg class="h-3.5 w-3.5 text-[#8C6314]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
                            <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>
                        </svg>
                        <span>{{ number_format((int) ($translator->published_products_count ?? $translator->translatedProducts()->published()->count())) }} টি অনূদিত বই</span>
                    </span>

                    <span class="bb-author-cta">
                        <span>বইসমূহ দেখুন</span>
                        <span aria-hidden="true">→</span>
                    </span>
                </a>
            @empty
                <div class="col-span-full rounded-2xl border border-dashed border-[#E6D7B8] bg-white px-6 py-12 text-center text-gray-500">
                    কোনো সক্রিয় অনুবাদক পাওয়া যায়নি।
                </div>
            @endforelse
        </div>

        @if ($translators->hasPages())
            <div class="rounded-2xl border border-[#EBE1CF] bg-white p-3.5 shadow-xs">
                {{ $translators->links('components.pagination') }}
            </div>
        @endif
    </main>
</x-layouts.app>

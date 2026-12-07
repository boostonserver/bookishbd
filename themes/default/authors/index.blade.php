<x-layouts.app>
    <main class="flex-1 max-w-[1250px] mx-auto px-6 md:px-12 py-8 space-y-6 w-full">
        <!-- Breadcrumbs -->
        <nav class="flex items-center space-x-2 text-xs font-medium text-gray-500 mb-2" aria-label="Breadcrumb">
            <a href="{{ route('index') }}" class="hover:text-[#9A7318] transition-colors" style="text-decoration: none;">হোম</a>
            <span class="text-gray-400">/</span>
            <span class="font-bold text-[#181512]">লেখক তালিকা</span>
        </nav>

        <!-- Section Header -->
        <div class="bb-section-header">
            <div class="flex items-center gap-3">
                <h1 class="bb-section-title" style="margin-bottom: 0;">
                    জনপ্রিয় ও প্রখ্যাত লেখকগণ
                </h1>
                <span class="hidden sm:inline-block text-[11px] font-bold text-[#8A6315] bg-[#FAF5EA] border border-[#E6D7B8] px-3 py-0.5 rounded-full">
                    মোট {{ $authors->total() ?? count($authors) }} জন লেখক
                </span>
            </div>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
            @forelse ($authors as $author)
                <a href="{{ route('authors.show', ['author' => $author->slug]) }}"
                    class="bb-author-card group">
                    <div class="bb-author-avatar-wrap">
                        @if ($author->photo_url)
                            <img src="{{ $author->photo_url }}" alt="{{ $author->name_bn ?: $author->name }}"
                                class="bb-author-avatar-img" loading="lazy">
                        @else
                            <span class="bb-author-initial">
                                {{ mb_substr($author->name_bn ?: $author->name, 0, 1) }}
                            </span>
                        @endif
                    </div>

                    <h2 class="bb-author-name">{{ $author->name_bn ?: $author->name }}</h2>

                    @php
                        $totalBooks = (int) $author->published_products_count + (int) ($author->published_translated_products_count ?? 0);
                    @endphp
                    <span class="bb-author-badge">
                        <svg class="h-3.5 w-3.5 text-[#8C6314]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
                            <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>
                        </svg>
                        <span>{{ number_format($totalBooks) }} টি বই</span>
                    </span>

                    <span class="bb-author-cta">
                        <span>বইসমূহ দেখুন</span>
                        <span aria-hidden="true">→</span>
                    </span>
                </a>
            @empty
                <div class="col-span-full rounded-2xl border border-dashed border-[#E6D7B8] bg-white px-6 py-12 text-center text-gray-500">
                    কোনো সক্রিয় লেখক পাওয়া যায়নি।
                </div>
            @endforelse
        </div>

        @if ($authors->hasPages())
            <div class="rounded-2xl border border-[#EBE1CF] bg-white p-3.5 shadow-xs">
                {{ $authors->links('components.pagination') }}
            </div>
        @endif
    </main>
</x-layouts.app>

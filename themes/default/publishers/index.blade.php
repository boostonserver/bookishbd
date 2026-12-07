<x-layouts.app
    title="প্রকাশনী তালিকা — জনপ্রিয় ও শীর্ষ প্রকাশনীসমূহ"
    description="গ্রন্থবাজারের সকল প্রকাশনীর তালিকা দেখুন এবং পছন্দের প্রকাশনীর বই সহজেই খুঁজে নিন।">
    <main class="flex-1 max-w-[1250px] mx-auto px-4 sm:px-6 md:px-12 py-6 sm:py-8 space-y-5 w-full">
        <!-- Breadcrumbs -->
        <nav class="flex items-center space-x-2 text-xs font-medium text-gray-500" aria-label="Breadcrumb">
            <a href="{{ route('index') }}" class="hover:text-[#9A7318] transition-colors" style="text-decoration: none;">হোম</a>
            <span class="text-gray-400">/</span>
            <span class="font-bold text-[#181512]">প্রকাশনী তালিকা</span>
        </nav>

        <!-- Section Header (Stacked on mobile so heading and search never collide) -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 border-b border-[#EBE1CF] pb-4">
            <div class="flex flex-wrap items-center gap-2.5">
                <h1 class="bb-section-title" style="margin-bottom: 0;">
                    জনপ্রিয় ও শীর্ষ প্রকাশনীসমূহ
                </h1>
                <span class="inline-block text-[11px] font-bold text-[#8A6315] bg-[#FAF5EA] border border-[#E6D7B8] px-3 py-0.5 rounded-full whitespace-nowrap">
                    মোট {{ number_format($publishers->total() ?? count($publishers)) }} টি প্রকাশনী
                </span>
            </div>

            <!-- Search & Sort Form -->
            <form method="GET" action="{{ route('publishers.index') }}" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2 w-full sm:w-auto">
                <div class="relative flex-1 sm:w-64">
                    <input type="text" name="search" value="{{ $search ?? '' }}"
                        placeholder="প্রকাশনীর নাম খুঁজুন..."
                        aria-label="প্রকাশনীর নাম খুঁজুন"
                        class="w-full h-10 bg-white border border-[#E6D7B8] rounded-xl pl-3.5 pr-9 text-xs text-[#181512] placeholder-gray-400 focus:outline-none focus:border-[#C9A84C] transition-colors">
                    <button type="submit" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-500 hover:text-[#9A7318] cursor-pointer" aria-label="খুঁজুন">
                        <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </button>
                </div>

                <select name="sort"
                    onchange="this.form.submit()"
                    aria-label="সাজানোর ধরন"
                    style="height: 40px; padding-top: 0; padding-bottom: 0; line-height: 38px;"
                    class="h-10 py-0 bg-white border border-[#E6D7B8] rounded-xl px-3 text-xs font-medium text-[#181512] focus:outline-none focus:border-[#C9A84C] cursor-pointer">
                    <option value="popular" {{ ($sort ?? 'popular') === 'popular' ? 'selected' : '' }}>সর্বাধিক বই</option>
                    <option value="name_asc" {{ ($sort ?? '') === 'name_asc' ? 'selected' : '' }}>নাম অনুযায়ী</option>
                </select>
            </form>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-3 sm:gap-5">
            @forelse ($publishers as $publisher)
                <a href="{{ route('publishers.show', ['publisher' => $publisher->id]) }}"
                    class="bb-author-card group">
                    <div class="bb-author-avatar-wrap">
                        @if ($publisher->photo_url)
                            <img src="{{ $publisher->photo_url }}"
                                alt="{{ $publisher->name }}"
                                class="bb-author-avatar-img" loading="lazy">
                        @else
                            <span class="bb-author-initial" style="color: #9A7318;">
                                <svg class="h-6 w-6 text-[#9A7318]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M3 21h18"/>
                                    <path d="M5 21V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16"/>
                                    <path d="M9 9h1"/>
                                    <path d="M9 13h1"/>
                                    <path d="M9 17h1"/>
                                    <path d="M14 9h1"/>
                                    <path d="M14 13h1"/>
                                    <path d="M14 17h1"/>
                                </svg>
                            </span>
                        @endif
                    </div>

                    <h2 class="bb-author-name">{{ $publisher->name }}</h2>

                    <span class="bb-author-badge">
                        <svg class="h-3.5 w-3.5 text-[#8C6314]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
                            <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>
                        </svg>
                        <span>{{ number_format((int) ($publisher->published_products_count ?? $publisher->products()->published()->count())) }} টি বই</span>
                    </span>

                    <span class="bb-author-cta">
                        <span>বইসমূহ দেখুন</span>
                        <span aria-hidden="true">→</span>
                    </span>
                </a>
            @empty
                <div class="col-span-full rounded-2xl border border-dashed border-[#E6D7B8] bg-white px-6 py-12 text-center text-gray-500">
                    কোনো প্রকাশনী পাওয়া যায়নি।
                </div>
            @endforelse
        </div>

        @if ($publishers->hasPages())
            <div class="rounded-2xl border border-[#EBE1CF] bg-white p-3.5 shadow-xs">
                {{ $publishers->links('components.pagination') }}
            </div>
        @endif
    </main>
</x-layouts.app>

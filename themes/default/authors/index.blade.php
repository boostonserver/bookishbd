<x-layouts.app
    title="লেখক তালিকা — জনপ্রিয় ও প্রখ্যাত লেখকগণ"
    description="গ্রন্থবাজারের সকল লেখক, অনুবাদক ও সম্পাদকের তালিকা দেখুন এবং নাম বা অক্ষর দিয়ে সহজেই খুঁজে নিন।">
    <main class="flex-1 max-w-[1250px] mx-auto px-4 sm:px-6 md:px-12 py-6 sm:py-8 space-y-5 w-full">
        <!-- Breadcrumbs -->
        <nav class="flex items-center space-x-2 text-xs font-medium text-gray-500" aria-label="Breadcrumb">
            <a href="{{ route('index') }}" class="hover:text-[#9A7318] transition-colors" style="text-decoration: none;">হোম</a>
            <span class="text-gray-400">/</span>
            <span class="font-bold text-[#181512]">লেখক তালিকা</span>
        </nav>

        <!-- Section Header + Search & Sort Toolbar -->
        <div class="flex flex-col gap-4 border-b border-[#EBE1CF] pb-5">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div class="flex flex-wrap items-center gap-2.5">
                    <h1 class="bb-section-title" style="margin-bottom: 0;">
                        জনপ্রিয় ও প্রখ্যাত লেখকগণ
                    </h1>
                    <span class="inline-block text-[11px] font-bold text-[#8A6315] bg-[#FAF5EA] border border-[#E6D7B8] px-3 py-0.5 rounded-full whitespace-nowrap">
                        মোট {{ number_format($authors->total() ?? count($authors)) }} জন লেখক
                    </span>
                </div>

                <form method="GET" action="{{ route('authors.index') }}" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2 w-full sm:w-auto">
                    @if (!empty($letter))
                        <input type="hidden" name="letter" value="{{ $letter }}">
                    @endif

                    <div class="relative flex-1 sm:w-64">
                        <input type="text"
                            name="search"
                            value="{{ $search ?? '' }}"
                            placeholder="লেখকের নাম খুঁজুন..."
                            aria-label="লেখকের নাম খুঁজুন"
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
                        <option value="name_asc" {{ ($sort ?? '') === 'name_asc' ? 'selected' : '' }}>নাম অনুযায়ী (ক-হ / A-Z)</option>
                    </select>

                    <label class="inline-flex items-center gap-2 h-10 px-3 rounded-xl border {{ !empty($hasBooksOnly) ? 'border-[#C9A84C] bg-[#FAF5EA] text-[#181512]' : 'border-[#E6D7B8] bg-white text-[#52473B]' }} text-xs font-medium cursor-pointer select-none whitespace-nowrap">
                        <input type="checkbox"
                            name="has_books"
                            value="1"
                            onchange="this.form.submit()"
                            {{ !empty($hasBooksOnly) ? 'checked' : '' }}
                            class="accent-[#9A7318] rounded">
                        <span>বই আছে</span>
                    </label>

                    @if (($search ?? '') !== '' || ($letter ?? '') !== '' || !empty($hasBooksOnly) || ($sort ?? 'popular') !== 'popular')
                        <a href="{{ route('authors.index') }}"
                            class="inline-flex items-center justify-center h-10 px-3 rounded-xl border border-[#E6D7B8] bg-[#FAF5EA] text-xs font-semibold text-[#8A6315] hover:border-[#C9A84C] whitespace-nowrap"
                            style="text-decoration: none;">
                            রিসেট
                        </a>
                    @endif
                </form>
            </div>

            <!-- Bangla & English Quick Alphabet Jump Strip -->
            @php
                $quickLetters = [
                    ['key' => '', 'label' => 'সব'],
                    ['key' => 'vowel', 'label' => 'অ-ঔ'],
                    ['key' => 'ক', 'label' => 'ক'],
                    ['key' => 'খ', 'label' => 'খ'],
                    ['key' => 'গ', 'label' => 'গ'],
                    ['key' => 'চ', 'label' => 'চ'],
                    ['key' => 'জ', 'label' => 'জ'],
                    ['key' => 'ত', 'label' => 'ত'],
                    ['key' => 'দ', 'label' => 'দ'],
                    ['key' => 'ন', 'label' => 'ন'],
                    ['key' => 'প', 'label' => 'প'],
                    ['key' => 'ফ', 'label' => 'ফ'],
                    ['key' => 'ব', 'label' => 'ব'],
                    ['key' => 'ভ', 'label' => 'ভ'],
                    ['key' => 'ম', 'label' => 'ম'],
                    ['key' => 'য', 'label' => 'য'],
                    ['key' => 'র', 'label' => 'র'],
                    ['key' => 'ল', 'label' => 'ল'],
                    ['key' => 'শ', 'label' => 'শ'],
                    ['key' => 'স', 'label' => 'স'],
                    ['key' => 'হ', 'label' => 'হ'],
                    ['key' => 'A', 'label' => 'A'],
                    ['key' => 'M', 'label' => 'M'],
                    ['key' => 'R', 'label' => 'R'],
                    ['key' => 'S', 'label' => 'S'],
                ];
            @endphp
            <div class="flex items-center gap-1.5 overflow-x-auto pb-1 sm:flex-wrap" aria-label="অক্ষর দিয়ে ফিল্টার">
                @foreach ($quickLetters as $item)
                    @php
                        $isActiveLetter = ($letter ?? '') === $item['key'];
                        $queryParams = array_filter([
                            'search' => ($search ?? '') !== '' ? $search : null,
                            'sort' => ($sort ?? 'popular') !== 'popular' ? $sort : null,
                            'has_books' => !empty($hasBooksOnly) ? '1' : null,
                            'letter' => $item['key'] !== '' ? $item['key'] : null,
                        ], static fn ($v) => $v !== null);
                    @endphp
                    <a href="{{ route('authors.index', $queryParams) }}"
                        class="shrink-0 inline-flex items-center justify-center min-w-[34px] h-8 px-2.5 rounded-lg text-xs font-semibold border transition-colors {{ $isActiveLetter ? 'bg-[#181512] text-[#E8C96A] border-[#C9A84C]' : 'bg-white text-[#382F24] border-[#EBE1CF] hover:border-[#C9A84C] hover:bg-[#FAF5EA]' }}"
                        style="text-decoration: none;">
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </div>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-3 sm:gap-5">
            @forelse ($authors as $author)
                @php
                    $authorDisplayName = $author->name_bn ?: $author->name;
                    $authorInitial = mb_substr($authorDisplayName, 0, 1);
                    $totalBooks = (int) $author->published_products_count
                        + (int) ($author->published_translated_products_count ?? 0)
                        + (int) ($author->published_edited_products_count ?? 0);
                @endphp
                <a href="{{ route('authors.show', ['author' => $author->slug]) }}"
                    class="bb-author-card group">
                    <div class="bb-author-avatar-wrap">
                        @if ($author->photo_url)
                            <img src="{{ $author->photo_url }}" alt="{{ $authorDisplayName }}"
                                class="bb-author-avatar-img"
                                loading="{{ $loop->index < 8 ? 'eager' : 'lazy' }}"
                                decoding="async"
                                onerror="this.style.display='none'; if (this.nextElementSibling) { this.nextElementSibling.style.display='inline-flex'; }">
                            <span class="bb-author-initial" style="display: none;">
                                {{ $authorInitial }}
                            </span>
                        @else
                            <span class="bb-author-initial">
                                {{ $authorInitial }}
                            </span>
                        @endif
                    </div>

                    <h2 class="bb-author-name" title="{{ $authorDisplayName }}">{{ $authorDisplayName }}</h2>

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
                    কোনো লেখক পাওয়া যায়নি। অন্য নাম বা অক্ষর দিয়ে চেষ্টা করুন।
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

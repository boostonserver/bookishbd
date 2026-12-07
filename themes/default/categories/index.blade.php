<x-layouts.app
    title="বইয়ের বিষয় ও ক্যাটাগরি"
    description="গ্রন্থবাজারের সকল বইয়ের বিষয় ও ক্যাটাগরি ব্রাউজ করুন এবং পছন্দের বিষয় সহজেই খুঁজে নিন।">
    <main class="flex-1 max-w-[1250px] mx-auto px-4 sm:px-6 md:px-12 py-6 sm:py-8 space-y-5 w-full">
        <!-- Breadcrumbs -->
        <nav class="flex items-center space-x-2 text-xs font-medium text-gray-500" aria-label="Breadcrumb">
            <a href="{{ route('index') }}" class="hover:text-[#9A7318] transition-colors" style="text-decoration: none;">হোম</a>
            <span class="text-gray-400">/</span>
            <span class="font-bold text-[#181512]">সকল বিষয় ও ক্যাটাগরি</span>
        </nav>

        <!-- Section Header + Instant Search & Filter -->
        <div class="flex flex-col gap-4 border-b border-[#EBE1CF] pb-5">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div class="flex flex-wrap items-center gap-2.5">
                    <h1 class="bb-section-title" style="margin-bottom: 0;">
                        বইয়ের বিষয় ও ক্যাটাগরি
                    </h1>
                    <span id="category-total-badge" class="inline-block text-[11px] font-bold text-[#8A6315] bg-[#FAF5EA] border border-[#E6D7B8] px-3 py-0.5 rounded-full whitespace-nowrap">
                        মোট {{ count($categories) }}টি বিষয়
                    </span>
                </div>

                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2 w-full sm:w-auto">
                    <div class="relative flex-1 sm:w-64">
                        <input type="text"
                            id="category-instant-search"
                            value="{{ $search ?? '' }}"
                            placeholder="বিষয় বা সাব-ক্যাটাগরি খুঁজুন..."
                            aria-label="বিষয় বা সাব-ক্যাটাগরি খুঁজুন"
                            class="w-full h-10 bg-white border border-[#E6D7B8] rounded-xl pl-3.5 pr-9 text-xs text-[#181512] placeholder-gray-400 focus:outline-none focus:border-[#C9A84C] transition-colors">
                        <span class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none" aria-hidden="true">
                            <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </span>
                    </div>

                    <div class="flex items-center gap-1.5" role="group" aria-label="ক্যাটাগরি ফিল্টার">
                        <button type="button" data-cat-filter="all" class="js-cat-filter-btn h-10 px-3 rounded-xl text-xs font-semibold border transition-colors bg-[#181512] text-[#E8C96A] border-[#C9A84C] cursor-pointer whitespace-nowrap">
                            সব বিষয়
                        </button>
                        <button type="button" data-cat-filter="with_children" class="js-cat-filter-btn h-10 px-3 rounded-xl text-xs font-semibold border transition-colors bg-white text-[#382F24] border-[#EBE1CF] hover:border-[#C9A84C] cursor-pointer whitespace-nowrap">
                            উপ-বিষয়সহ
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Categories Grid (Matching Homepage Exact Geometry) -->
        <div id="categories-grid" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 xl:grid-cols-7 gap-3 sm:gap-4">
            @forelse ($categories as $category)
                @php
                    $children = $category['children'] ?? [];
                    $childCount = count($children);
                    $bookCount = (int) ($categoryBookCounts[$category['id']] ?? 0);
                    $childNames = collect($children)->pluck('name')->implode(' ');
                    $searchBlob = mb_strtolower(trim($category['name'] . ' ' . $childNames));
                    $countLabel = $childCount > 0
                        ? $childCount . 'টি বিষয়'
                        : ($bookCount > 0 ? number_format($bookCount) . 'টি বই' : 'বই সংগ্রহ');
                @endphp
                <a href="{{ route('categories.show', ['category' => $category['slug']]) }}"
                    class="bb-category-card group js-category-card"
                    data-cat-name="{{ $searchBlob }}"
                    data-has-children="{{ $childCount > 0 ? '1' : '0' }}"
                    style="text-decoration: none;">
                    <div class="bb-category-icon-wrap">
                        @include('components._category-icon', ['name' => $category['name'], 'imageUrl' => $category['image_url']])
                    </div>

                    <div class="bb-category-title-wrap">
                        <h3 class="bb-category-name" title="{{ $category['name'] }}">
                            {{ $category['name'] }}
                        </h3>
                    </div>

                    <span class="bb-category-count whitespace-nowrap">
                        {{ $countLabel }}
                    </span>
                </a>
            @empty
                <div class="col-span-full rounded-2xl border border-dashed border-[#E6D7B8] bg-white px-6 py-12 text-center text-gray-500">
                    বর্তমানে কোনো ক্যাটাগরি পাওয়া যায়নি।
                </div>
            @endforelse
        </div>

        <div id="category-empty-search" class="hidden rounded-2xl border border-dashed border-[#E6D7B8] bg-white px-6 py-12 text-center text-gray-500 text-sm">
            এই নামে কোনো বিষয় পাওয়া যায়নি। অন্য শব্দ দিয়ে খুঁজে দেখুন।
        </div>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const searchInput = document.getElementById('category-instant-search');
            const filterBtns = Array.from(document.querySelectorAll('.js-cat-filter-btn'));
            const cards = Array.from(document.querySelectorAll('.js-category-card'));
            const totalBadge = document.getElementById('category-total-badge');
            const emptyState = document.getElementById('category-empty-search');

            if (!cards.length) return;

            let activeFilter = @json($filter ?? 'all');

            const applyFilter = () => {
                const query = (searchInput ? searchInput.value : '').trim().toLowerCase();
                let visibleCount = 0;

                cards.forEach((card) => {
                    const nameBlob = card.getAttribute('data-cat-name') || '';
                    const hasChildren = card.getAttribute('data-has-children') === '1';
                    const matchesQuery = query === '' || nameBlob.includes(query);
                    const matchesFilter = activeFilter !== 'with_children' || hasChildren;

                    if (matchesQuery && matchesFilter) {
                        card.style.removeProperty('display');
                        visibleCount++;
                    } else {
                        card.style.setProperty('display', 'none', 'important');
                    }
                });

                if (totalBadge) {
                    totalBadge.textContent = `মোট ${visibleCount}টি বিষয়`;
                }

                if (emptyState) {
                    emptyState.classList.toggle('hidden', visibleCount > 0);
                }
            };

            filterBtns.forEach((btn) => {
                btn.addEventListener('click', () => {
                    activeFilter = btn.getAttribute('data-cat-filter') || 'all';
                    filterBtns.forEach((b) => {
                        const isSelected = b === btn;
                        b.className = isSelected
                            ? 'js-cat-filter-btn h-10 px-3 rounded-xl text-xs font-semibold border transition-colors bg-[#181512] text-[#E8C96A] border-[#C9A84C] cursor-pointer whitespace-nowrap'
                            : 'js-cat-filter-btn h-10 px-3 rounded-xl text-xs font-semibold border transition-colors bg-white text-[#382F24] border-[#EBE1CF] hover:border-[#C9A84C] cursor-pointer whitespace-nowrap';
                    });
                    applyFilter();
                });
            });

            if (searchInput) {
                searchInput.addEventListener('input', applyFilter);
            }

            if ((searchInput && searchInput.value.trim() !== '') || activeFilter !== 'all') {
                applyFilter();
            }
        });
    </script>
</x-layouts.app>

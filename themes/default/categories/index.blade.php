<x-layouts.app>
    <main class="flex-1 max-w-[1250px] mx-auto px-6 md:px-12 py-8 space-y-6 w-full">
        <!-- Breadcrumbs -->
        <nav class="flex items-center space-x-2 text-xs font-medium text-gray-500 mb-2" aria-label="Breadcrumb">
            <a href="{{ route('index') }}" class="hover:text-[#9A7318] transition-colors" style="text-decoration: none;">হোম</a>
            <span class="text-gray-400">/</span>
            <span class="font-bold text-[#181512]">সকল বিষয় ও ক্যাটাগরি</span>
        </nav>

        <!-- Section Header -->
        <div class="bb-section-header">
            <div class="flex items-center gap-3">
                <h1 class="bb-section-title" style="margin-bottom: 0;">
                    বইয়ের বিষয় ও ক্যাটাগরি
                </h1>
                <span class="hidden sm:inline-block text-[11px] font-bold text-[#8A6315] bg-[#FAF5EA] border border-[#E6D7B8] px-3 py-0.5 rounded-full">
                    মোট {{ count($categories) }}টি বিষয়
                </span>
            </div>
        </div>

        <!-- Categories Grid (Matching Homepage Exact Geometry) -->
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 xl:grid-cols-8 gap-3 sm:gap-4">
            @forelse ($categories as $category)
                <a href="{{ route('categories.show', ['category' => $category['slug']]) }}"
                    class="bb-category-card group" style="text-decoration: none;">
                    <div class="bb-category-icon-wrap">
                        @include('components._category-icon', ['name' => $category['name'], 'imageUrl' => $category['image_url']])
                    </div>

                    <div class="bb-category-title-wrap">
                        <h3 class="bb-category-name" title="{{ $category['name'] }}">
                            {{ $category['name'] }}
                        </h3>
                    </div>

                    <span class="bb-category-count">
                        @php
                            $childCount = count($category['children'] ?? []);
                        @endphp
                        {{ $childCount > 0 ? $childCount . 'টি বিষয়' : 'বই সংগ্রহ' }}
                    </span>
                </a>
            @empty
                <div class="col-span-full rounded-2xl border border-dashed border-[#E6D7B8] bg-white px-6 py-12 text-center text-gray-500">
                    বর্তমানে কোনো ক্যাটাগরি পাওয়া যায়নি।
                </div>
            @endforelse
        </div>
    </main>
</x-layouts.app>

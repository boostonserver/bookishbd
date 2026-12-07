@php
    $selectedName = $selectedSubcategory['name'] ?? null;
    $pageTitle = $selectedName ?: $category['name'];
    $pageDesc = $selectedSubcategory['description'] ?? $category['description'] ?? null;
    $filterQuery = request()->except(['page']);
    $resetQuery = array_filter([
        'subcategory' => $selectedSubcategory['slug'] ?? null,
    ]);
@endphp

<x-layouts.app :page-title="$pageTitle" :page-description="$pageDesc">

    <main class="mx-auto w-full max-w-[1250px] flex-1 space-y-6 px-4 py-8 sm:px-6 md:px-12">
        <!-- Breadcrumb Navigation -->
        <nav class="bb-product-breadcrumb mb-0" aria-label="Breadcrumb">
            <a href="{{ route('index') }}">হোম</a>
            <span aria-hidden="true">&gt;</span>
            <a href="{{ route('categories.index') }}">বইয়ের বিষয়</a>
            @if ($selectedName)
                <span aria-hidden="true">&gt;</span>
                <a href="{{ route('categories.show', ['category' => $category['slug']]) }}">{{ $category['name'] }}</a>
            @endif
            <span aria-hidden="true">&gt;</span>
            <span class="font-bold text-[#181512]" aria-current="page">{{ $pageTitle }}</span>
        </nav>

        <!-- Category Header -->
        <header class="relative overflow-hidden rounded-2xl border border-[#E8DFD0] bg-white p-5 sm:p-6 shadow-xs">
            <div class="flex flex-col sm:flex-row items-center sm:items-start gap-5">
                <!-- Category Icon Frame -->
                <div class="flex h-16 w-16 sm:h-20 sm:w-20 flex-shrink-0 items-center justify-center overflow-hidden rounded-2xl border-2 border-[#E5D7BE] bg-[#FAF5EA] p-3 shadow-xs">
                    @if (filled($category['image_url'] ?? null))
                        <img src="{{ $category['image_url'] }}" alt="{{ $pageTitle }}" class="h-full w-full object-contain">
                    @else
                        <svg class="h-9 w-9 text-[#C9A84C]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
                            <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>
                        </svg>
                    @endif
                </div>

                <!-- Info -->
                <div class="flex-1 text-center sm:text-left min-w-0 w-full">
                    <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
                        <div class="space-y-1">
                            <!-- Badges -->
                            <div class="flex items-center gap-2 justify-center sm:justify-start flex-wrap">
                                <span class="inline-flex items-center gap-1.5 rounded-full border border-[#E5D5B8] bg-[#FAF5EA] px-3 py-0.5 text-xs font-bold text-[#8C6314]">
                                    <svg class="h-3.5 w-3.5 text-[#8C6314]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/>
                                        <circle cx="7" cy="7" r="1.5" fill="currentColor"/>
                                    </svg>
                                    <span>বিষয় ও ক্যাটাগরি</span>
                                </span>
                                <span class="inline-flex items-center gap-1.5 rounded-full border border-[#E8DFD0] bg-[#FAF7F0] px-3 py-0.5 text-xs font-semibold text-[#786C5E]">
                                    <svg class="h-3.5 w-3.5 text-[#8C6314]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
                                        <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>
                                    </svg>
                                    <span>মোট <strong class="text-[#181512] font-bold">{{ number_format($products->total()) }}</strong> টি বই</span>
                                </span>
                            </div>

                            <!-- Category Title -->
                            <h1 class="font-sans text-2xl sm:text-3xl font-bold text-[#181512] leading-tight pt-1">
                                {{ $pageTitle }}
                            </h1>

                            @if (filled($selectedSubcategory['description'] ?? $category['description'] ?? null))
                                <p class="text-xs sm:text-sm text-[#5C5243] leading-relaxed max-w-3xl pt-1" style="font-family: 'Hind Siliguri', sans-serif;">
                                    {{ $selectedSubcategory['description'] ?? $category['description'] }}
                                </p>
                            @endif
                        </div>

                        <!-- Stat Pill (Visible on tablet & desktop, hidden on mobile to avoid duplication) -->
                        <div class="hidden sm:flex flex-col items-center justify-center rounded-2xl border border-[#E5D7BE] bg-[#FAF7F0] px-5 py-3 text-center min-w-[120px] flex-shrink-0 shadow-2xs self-center sm:self-start">
                            <span class="text-xs font-semibold text-[#8C6314]">মোট বই</span>
                            <span class="font-sans text-2xl font-black text-[#181512] mt-0.5">{{ number_format($products->total()) }}</span>
                        </div>
                    </div>

                    @if (count($subcategories) > 0)
                        <div class="mt-4 pt-3.5 border-t border-[#F2ECE1]">
                            <div class="flex items-center gap-2 mb-2">
                                <span class="text-xs font-bold text-[#8C6314]">সাব-ক্যাটাগরি সমূহ:</span>
                            </div>
                            <div class="flex flex-wrap gap-2 justify-center sm:justify-start">
                                <a href="{{ route('categories.show', ['category' => $category['slug'], ...request()->except(['page', 'subcategory'])]) }}"
                                   class="bb-subcat-pill {{ $selectedSubcategory === null ? 'is-active' : '' }}">
                                    <span>সকল সাব-ক্যাটাগরি</span>
                                </a>
                                @foreach ($subcategories as $subcategory)
                                    @php
                                        $isActive = ($selectedSubcategory['id'] ?? null) === $subcategory['id'];
                                        $subcategoryUrl = route('categories.show', [
                                            'category' => $category['slug'],
                                            ...request()->except(['page', 'subcategory']),
                                            'subcategory' => $subcategory['slug'],
                                        ]);
                                    @endphp

                                    <a href="{{ $subcategoryUrl }}"
                                       @if ($isActive) aria-current="page" @endif
                                       class="bb-subcat-pill {{ $isActive ? 'is-active' : '' }}">
                                        <span>{{ $subcategory['name'] }}</span>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </header>

        <div class="grid grid-cols-1 gap-8 lg:grid-cols-12">
            <!-- Sidebar Filter (Desktop only, sticky) -->
            <aside class="hidden lg:block lg:col-span-3">
                <div class="bb-filter-aside bb-filter-aside-sticky">
                    <div class="bb-filter-header">
                        <h2 class="bb-filter-title flex items-center gap-1.5">
                            <svg class="bb-filter-icon inline-block h-4 w-4 text-[#8C6314]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <line x1="4" y1="21" x2="4" y2="14"/>
                                <line x1="4" y1="10" x2="4" y2="3"/>
                                <line x1="12" y1="21" x2="12" y2="12"/>
                                <line x1="12" y1="8" x2="12" y2="3"/>
                                <line x1="20" y1="21" x2="20" y2="16"/>
                                <line x1="20" y1="12" x2="20" y2="3"/>
                                <line x1="1" y1="14" x2="7" y2="14"/>
                                <line x1="9" y1="8" x2="15" y2="8"/>
                                <line x1="17" y1="16" x2="23" y2="16"/>
                            </svg>
                            <span>ফিল্টার</span>
                        </h2>
                        <a href="{{ route('categories.show', ['category' => $category['slug'], ...$resetQuery]) }}" class="bb-filter-reset">
                            রিসেট
                        </a>
                    </div>

                    @if (count($subcategories) > 0)
                        <div class="bb-filter-group">
                            <label class="bb-filter-label">সাব-ক্যাটাগরি</label>
                            <div style="max-height: 220px; overflow-y: auto; display: flex; flex-direction: column; gap: 4px; padding-right: 4px;">
                                <a href="{{ route('categories.show', ['category' => $category['slug'], ...request()->except(['page', 'subcategory'])]) }}"
                                   style="font-family: 'Hind Siliguri', sans-serif; font-size: 13px; font-weight: {{ $selectedSubcategory === null ? '700' : '500' }}; color: {{ $selectedSubcategory === null ? '#9A7318' : '#4A3E2D' }}; padding: 6px 10px; border-radius: 8px; background: {{ $selectedSubcategory === null ? '#FAF5EA' : 'transparent' }}; border: 1px solid {{ $selectedSubcategory === null ? '#E5D7BE' : 'transparent' }}; display: flex; align-items: center; justify-content: space-between; text-decoration: none; transition: all 0.15s ease;">
                                    <span>সকল সাব-ক্যাটাগরি</span>
                                    @if ($selectedSubcategory === null)
                                        <svg class="w-3.5 h-3.5 text-[#9A7318]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                    @endif
                                </a>
                                @foreach ($subcategories as $subcategory)
                                    @php
                                        $isSubActive = ($selectedSubcategory['id'] ?? null) === $subcategory['id'];
                                    @endphp
                                    <a href="{{ route('categories.show', [
                                            'category' => $category['slug'],
                                            ...request()->except(['page', 'subcategory']),
                                            'subcategory' => $subcategory['slug'],
                                        ]) }}"
                                       style="font-family: 'Hind Siliguri', sans-serif; font-size: 13px; font-weight: {{ $isSubActive ? '700' : '500' }}; color: {{ $isSubActive ? '#9A7318' : '#4A3E2D' }}; padding: 6px 10px; border-radius: 8px; background: {{ $isSubActive ? '#FAF5EA' : 'transparent' }}; border: 1px solid {{ $isSubActive ? '#E5D7BE' : 'transparent' }}; display: flex; align-items: center; justify-content: space-between; text-decoration: none; transition: all 0.15s ease;">
                                        <span class="truncate">{{ $subcategory['name'] }}</span>
                                        @if ($isSubActive)
                                            <svg class="w-3.5 h-3.5 text-[#9A7318] flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                        @endif
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @elseif (!empty($rootCategories) && count($rootCategories) > 1)
                        <div class="bb-filter-group">
                            <label class="bb-filter-label">অন্যান্য বিষয় ও ক্যাটাগরি</label>
                            <div style="max-height: 220px; overflow-y: auto; display: flex; flex-direction: column; gap: 4px; padding-right: 4px;">
                                @foreach ($rootCategories as $rCat)
                                    @php
                                        $isCurrentRoot = (int) $rCat['id'] === (int) $category['id'];
                                    @endphp
                                    <a href="{{ route('categories.show', ['category' => $rCat['slug']]) }}"
                                       style="font-family: 'Hind Siliguri', sans-serif; font-size: 13px; font-weight: {{ $isCurrentRoot ? '700' : '500' }}; color: {{ $isCurrentRoot ? '#9A7318' : '#4A3E2D' }}; padding: 6px 10px; border-radius: 8px; background: {{ $isCurrentRoot ? '#FAF5EA' : 'transparent' }}; border: 1px solid {{ $isCurrentRoot ? '#E5D7BE' : 'transparent' }}; display: flex; align-items: center; justify-content: space-between; text-decoration: none; transition: all 0.15s ease;">
                                        <span class="truncate">{{ $rCat['name'] }}</span>
                                        @if ($isCurrentRoot)
                                            <svg class="w-3.5 h-3.5 text-[#9A7318] flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                        @endif
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <form id="category-filter-form" method="GET" action="{{ route('categories.show', ['category' => $category['slug']]) }}" style="display: flex; flex-direction: column; gap: 16px;">
                        @if ($selectedSubcategory)
                            <input type="hidden" name="subcategory" value="{{ $selectedSubcategory['slug'] }}">
                        @endif

                        <input type="hidden" name="sort" value="{{ $filters['sort'] ?? 'newest' }}" id="category-sort-value">
                        <input type="hidden" name="per_page" value="{{ request('per_page', 24) }}">

                        <!-- Price Inputs -->
                        <div class="bb-filter-group-bordered">
                            <label class="bb-filter-label">মূল্য পরিসর</label>
                            <div class="bb-filter-price-boxes">
                                <div class="bb-filter-price-col">
                                    <span class="bb-filter-price-sublabel">সর্বনিম্ন</span>
                                    <div class="bb-filter-price-field-wrap">
                                        <span class="bb-filter-currency-sign">৳</span>
                                        <input type="number" name="min_price" min="0" step="1"
                                               value="{{ old('min_price', $filters['min_price'] ?? '') }}"
                                               placeholder="{{ (int) $priceBounds['min'] }}"
                                               class="bb-filter-price-input">
                                    </div>
                                </div>
                                <div class="bb-filter-price-col">
                                    <span class="bb-filter-price-sublabel">সর্বোচ্চ</span>
                                    <div class="bb-filter-price-field-wrap">
                                        <span class="bb-filter-currency-sign">৳</span>
                                        <input type="number" name="max_price" min="0" step="1"
                                               value="{{ old('max_price', $filters['max_price'] ?? '') }}"
                                               placeholder="{{ (int) $priceBounds['max'] }}"
                                               class="bb-filter-price-input">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Customer Review & Rating Filter -->
                        <div class="bb-filter-group-bordered">
                            <div class="flex items-center justify-between mb-2">
                                <label class="bb-filter-label" style="margin-bottom: 0;">গ্রাহক রিভিউ ও রেটিং</label>
                                @if(!empty($filters['min_rating']))
                                    <a href="{{ request()->fullUrlWithoutQuery('min_rating') }}" class="text-[11px] text-[#8C6314] hover:underline font-semibold" style="text-decoration: none;">রিসেট</a>
                                @endif
                            </div>
                            <div class="space-y-1.5 pt-1">
                                <label class="flex items-center justify-between p-2 rounded-xl border cursor-pointer transition {{ empty($filters['min_rating']) ? 'border-[#C9A84C] bg-[#FAF5EA] font-bold text-[#181512]' : 'border-[#EBE1CF]/70 hover:border-[#C9A84C]/60 hover:bg-[#FAF8F5] text-[#383025]' }}" style="font-family: 'Hind Siliguri', sans-serif; font-size: 12.5px;">
                                    <div class="flex items-center gap-2">
                                        <input type="radio" name="min_rating" value="" {{ empty($filters['min_rating']) ? 'checked' : '' }} onchange="this.form.requestSubmit()" class="accent-[#8C6314] text-[#8C6314]">
                                        <span>সকল রেটিং</span>
                                    </div>
                                </label>
                                @foreach([5 => '৫.০ স্টার', 4 => '৪.০ ও তদূর্ধ্ব', 3 => '৩.০ ও তদূর্ধ্ব'] as $stars => $label)
                                    @php
                                        $isSelected = ((int)($filters['min_rating'] ?? 0)) === $stars;
                                    @endphp
                                    <label class="flex items-center justify-between p-2 rounded-xl border cursor-pointer transition {{ $isSelected ? 'border-[#C9A84C] bg-[#FAF5EA] font-bold text-[#181512]' : 'border-[#EBE1CF]/70 hover:border-[#C9A84C]/60 hover:bg-[#FAF8F5] text-[#383025]' }}" style="font-family: 'Hind Siliguri', sans-serif; font-size: 12.5px;">
                                        <div class="flex items-center gap-2">
                                            <input type="radio" name="min_rating" value="{{ $stars }}" {{ $isSelected ? 'checked' : '' }} onchange="this.form.requestSubmit()" class="accent-[#8C6314] text-[#8C6314]">
                                            <span class="flex items-center text-[#E5A812] tracking-tighter text-sm" aria-hidden="true">
                                                @for($s = 1; $s <= 5; $s++)
                                                    @if($s <= $stars)
                                                        ★
                                                    @else
                                                        <span class="text-gray-300">★</span>
                                                    @endif
                                                @endfor
                                            </span>
                                            <span>{{ $label }}</span>
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <!-- Stock Checkbox -->
                        <div class="bb-filter-stock-wrap">
                            <input type="checkbox" id="stock-checkbox" name="stock" value="in_stock"
                                   @checked(($filters['stock'] ?? null) === 'in_stock') class="bb-filter-checkbox">
                            <label for="stock-checkbox" class="bb-filter-stock-label">
                                শুধুমাত্র স্টকে থাকা বই
                            </label>
                        </div>

                        <!-- Apply Filter Button -->
                        <button type="submit" class="bb-filter-submit-btn">
                            ফিল্টার প্রয়োগ করুন
                        </button>
                    </form>
                </div>
            </aside>

            <!-- Products Section -->
            <section class="space-y-6 lg:col-span-9" aria-label="Category products">
                @include('components._catalog-combos-showcase', [
                    'combos' => $featuredCombos ?? collect(),
                    'title' => $category['name'] . '-এর বিশেষ কম্বো ও বক্সসেট প্যাকেজ',
                    'subtitle' => 'এক ক্লিকে আকর্ষণীয় সাশ্রয়ী মূল্যে পুরো সেট অর্ডার করুন',
                ])

                <!-- Mobile Action Toolbar (Filter Trigger + Sort Selector) -->
                <div class="bb-catalog-mobile-toolbar lg:hidden">
                    <button type="button" class="bb-catalog-mobile-filter-btn" id="open-filter-drawer-btn">
                        <svg class="h-4 w-4 text-[#8C6314]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <line x1="4" y1="21" x2="4" y2="14"/>
                            <line x1="4" y1="10" x2="4" y2="3"/>
                            <line x1="12" y1="21" x2="12" y2="12"/>
                            <line x1="12" y1="8" x2="12" y2="3"/>
                            <line x1="20" y1="21" x2="20" y2="16"/>
                            <line x1="20" y1="12" x2="20" y2="3"/>
                            <line x1="1" y1="14" x2="7" y2="14"/>
                            <line x1="9" y1="8" x2="15" y2="8"/>
                            <line x1="17" y1="16" x2="23" y2="16"/>
                        </svg>
                        <span>ফিল্টার</span>
                        @php
                            $activeFilterCount = 0;
                            if (filled(request('min_price'))) $activeFilterCount++;
                            if (filled(request('max_price'))) $activeFilterCount++;
                            if (request('stock') === 'in_stock') $activeFilterCount++;
                            if (filled(request('subcategory'))) $activeFilterCount++;
                            if (filled(request('min_rating'))) $activeFilterCount++;
                        @endphp
                        @if ($activeFilterCount > 0)
                            <span class="bb-filter-count-badge">{{ $activeFilterCount }}</span>
                        @endif
                    </button>

                    <div class="bb-catalog-mobile-sort-wrap">
                        <select id="mobile-category-sort-control" class="bb-catalog-mobile-sort-select" aria-label="বই সাজান">
                            <option value="newest" @selected(($filters['sort'] ?? 'newest') === 'newest')>সর্বশেষ প্রকাশিত</option>
                            <option value="rating_desc" @selected(($filters['sort'] ?? null) === 'rating_desc')>সর্বোচ্চ রেটিং ও রিভিউ</option>
                            <option value="price_asc" @selected(($filters['sort'] ?? null) === 'price_asc')>মূল্য: কম থেকে বেশি</option>
                            <option value="price_desc" @selected(($filters['sort'] ?? null) === 'price_desc')>মূল্য: বেশি থেকে কম</option>
                            <option value="name_asc" @selected(($filters['sort'] ?? null) === 'name_asc')>নামের বর্ণানুসারে (A–Z)</option>
                        </select>
                    </div>
                </div>

                <!-- Desktop Sorting & Count Bar -->
                <div class="hidden lg:flex items-center justify-between rounded-2xl border border-[#EBE1CF] bg-white p-4 shadow-2xs">
                    <p style="font-family: 'Hind Siliguri', sans-serif; font-size: 13.5px; font-weight: 600; color: #5C5243; margin: 0;">
                        {{ number_format($products->firstItem() ?? 0) }}–{{ number_format($products->lastItem() ?? 0) }} টি বই দেখানো হচ্ছে (মোট {{ number_format($products->total()) }} টির মধ্যে)
                    </p>

                    <label class="flex items-center gap-2" style="font-family: 'Hind Siliguri', sans-serif; font-size: 13.5px; font-weight: 700; color: #181512; margin: 0;">
                        <span>সাজান:</span>
                        <select name="sort-control" id="category-sort-control" class="bb-catalog-mobile-sort-select">
                            <option value="newest" @selected(($filters['sort'] ?? 'newest') === 'newest')>সর্বশেষ প্রকাশিত</option>
                            <option value="rating_desc" @selected(($filters['sort'] ?? null) === 'rating_desc')>সর্বোচ্চ রেটিং ও রিভিউ</option>
                            <option value="price_asc" @selected(($filters['sort'] ?? null) === 'price_asc')>মূল্য: কম থেকে বেশি</option>
                            <option value="price_desc" @selected(($filters['sort'] ?? null) === 'price_desc')>মূল্য: বেশি থেকে কম</option>
                            <option value="name_asc" @selected(($filters['sort'] ?? null) === 'name_asc')>নামের বর্ণানুসারে (A–Z)</option>
                        </select>
                    </label>
                </div>

                @if ($products->isNotEmpty())
                    <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 xl:grid-cols-4" style="column-gap: 16px; row-gap: 28px;">
                        @foreach ($products as $product)
                            @include('components._product-card', ['product' => $product])
                        @endforeach
                    </div>
                @else
                    <div class="rounded-2xl border border-dashed border-[#E6D7B8] bg-white px-6 py-16 text-center">
                        <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-full bg-[#FAF5EA] text-[#8C6314]">
                            <svg class="h-6 w-6 text-[#8C6314]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
                                <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>
                            </svg>
                        </div>
                        <h2 class="font-sans text-base font-bold text-[#181512]">কোনো বই পাওয়া যায়নি</h2>
                        <p class="mt-1 text-xs text-[#7A6C5B]">ফিল্টার পরিবর্তন করে আবার চেষ্টা করুন।</p>
                        <a href="{{ route('categories.show', ['category' => $category['slug']]) }}"
                           class="mt-4 inline-flex rounded-full bg-[#181512] text-[#E8C96A] border border-[#C9A84C]/40 px-5 py-2 text-xs font-bold transition hover:bg-[#C9A84C] hover:text-[#12100E]" style="text-decoration: none;">
                            সকল বই দেখুন
                        </a>
                    </div>
                @endif

                <!-- Luxury Master Pagination -->
                @if ($products->hasPages())
                    <div class="rounded-2xl border border-[#EBE1CF] bg-white p-3.5 shadow-xs" style="margin-top: 24px;">
                        {{ $products->onEachSide(1)->links('components.pagination') }}
                    </div>
                @endif
            </section>
        </div>

        <!-- Mobile Filter Drawer Backdrop & Panel -->
        <div id="bb-filter-drawer-backdrop" class="bb-filter-drawer-backdrop" aria-hidden="true"></div>
        <div id="bb-filter-drawer-panel" class="bb-filter-drawer-panel" role="dialog" aria-modal="true" aria-labelledby="bb-drawer-heading">
            <div class="bb-filter-drawer-header">
                <h3 id="bb-drawer-heading" class="bb-filter-drawer-title">
                    <svg class="h-4 w-4 text-[#8C6314]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <line x1="4" y1="21" x2="4" y2="14"/><line x1="4" y1="10" x2="4" y2="3"/>
                        <line x1="12" y1="21" x2="12" y2="12"/><line x1="12" y1="8" x2="12" y2="3"/>
                        <line x1="20" y1="21" x2="20" y2="16"/><line x1="20" y1="12" x2="20" y2="3"/>
                        <line x1="1" y1="14" x2="7" y2="14"/><line x1="9" y1="8" x2="15" y2="8"/><line x1="17" y1="16" x2="23" y2="16"/>
                    </svg>
                    <span>ফিল্টার করুন</span>
                </h3>
                <div class="flex items-center gap-3">
                    <a href="{{ route('categories.show', ['category' => $category['slug'], ...$resetQuery]) }}" class="bb-filter-reset">
                        রিসেট
                    </a>
                    <button type="button" id="close-filter-drawer-btn" class="bb-filter-drawer-close-btn" aria-label="বন্ধ করুন">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="18" y1="6" x2="6" y2="18"></line>
                            <line x1="6" y1="6" x2="18" y2="18"></line>
                        </svg>
                    </button>
                </div>
            </div>

            <div class="bb-filter-drawer-body">
                @if (count($subcategories) > 0)
                    <div class="bb-filter-group">
                        <label class="bb-filter-label">সাব-ক্যাটাগরি</label>
                        <div class="flex flex-wrap gap-2 max-h-44 overflow-y-auto pr-1">
                            <a href="{{ route('categories.show', ['category' => $category['slug'], ...request()->except(['page', 'subcategory'])]) }}"
                               class="bb-subcat-pill {{ $selectedSubcategory === null ? 'is-active' : '' }}">
                                সকল সাব-ক্যাটাগরি
                            </a>
                            @foreach ($subcategories as $subcategory)
                                <a href="{{ route('categories.show', [
                                        'category' => $category['slug'],
                                        ...request()->except(['page', 'subcategory']),
                                        'subcategory' => $subcategory['slug'],
                                    ]) }}"
                                   class="bb-subcat-pill {{ ($selectedSubcategory['id'] ?? null) === $subcategory['id'] ? 'is-active' : '' }}">
                                    {{ $subcategory['name'] }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                @elseif (!empty($rootCategories) && count($rootCategories) > 1)
                    <div class="bb-filter-group">
                        <label class="bb-filter-label">অন্যান্য বিষয় ও ক্যাটাগরি</label>
                        <div class="flex flex-wrap gap-2 max-h-44 overflow-y-auto pr-1">
                            @foreach ($rootCategories as $rCat)
                                @php
                                    $isCurrentRoot = (int) $rCat['id'] === (int) $category['id'];
                                @endphp
                                <a href="{{ route('categories.show', ['category' => $rCat['slug']]) }}"
                                   class="bb-subcat-pill {{ $isCurrentRoot ? 'is-active' : '' }}">
                                    {{ $rCat['name'] }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif

                <form id="mobile-category-filter-form" method="GET" action="{{ route('categories.show', ['category' => $category['slug']]) }}" class="flex flex-col gap-4">
                    @if ($selectedSubcategory)
                        <input type="hidden" name="subcategory" value="{{ $selectedSubcategory['slug'] }}">
                    @endif
                    <input type="hidden" name="sort" value="{{ $filters['sort'] ?? 'newest' }}" id="mobile-filter-sort-value">
                    <input type="hidden" name="per_page" value="{{ request('per_page', 24) }}">

                    <!-- Price Inputs -->
                    <div class="bb-filter-group-bordered">
                        <label class="bb-filter-label">মূল্য পরিসর</label>
                        <div class="bb-filter-price-boxes">
                            <div class="bb-filter-price-col">
                                <span class="bb-filter-price-sublabel">সর্বনিম্ন</span>
                                <div class="bb-filter-price-field-wrap">
                                    <span class="bb-filter-currency-sign">৳</span>
                                    <input type="number" name="min_price" min="0" step="1"
                                           value="{{ old('min_price', $filters['min_price'] ?? '') }}"
                                           placeholder="{{ (int) $priceBounds['min'] }}"
                                           class="bb-filter-price-input">
                                </div>
                            </div>
                            <div class="bb-filter-price-col">
                                <span class="bb-filter-price-sublabel">সর্বোচ্চ</span>
                                <div class="bb-filter-price-field-wrap">
                                    <span class="bb-filter-currency-sign">৳</span>
                                    <input type="number" name="max_price" min="0" step="1"
                                           value="{{ old('max_price', $filters['max_price'] ?? '') }}"
                                           placeholder="{{ (int) $priceBounds['max'] }}"
                                           class="bb-filter-price-input">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Customer Review & Rating Filter (Mobile) -->
                    <div class="bb-filter-group-bordered">
                        <div class="flex items-center justify-between mb-2">
                            <label class="bb-filter-label" style="margin-bottom: 0;">গ্রাহক রিভিউ ও রেটিং</label>
                            @if(!empty($filters['min_rating']))
                                <a href="{{ request()->fullUrlWithoutQuery('min_rating') }}" class="text-[11px] text-[#8C6314] hover:underline font-semibold" style="text-decoration: none;">রিসেট</a>
                            @endif
                        </div>
                        <div class="space-y-1.5 pt-1">
                            <label class="flex items-center justify-between p-2 rounded-xl border cursor-pointer transition {{ empty($filters['min_rating']) ? 'border-[#C9A84C] bg-[#FAF5EA] font-bold text-[#181512]' : 'border-[#EBE1CF]/70 hover:border-[#C9A84C]/60 hover:bg-[#FAF8F5] text-[#383025]' }}" style="font-family: 'Hind Siliguri', sans-serif; font-size: 13px;">
                                <div class="flex items-center gap-2">
                                    <input type="radio" name="min_rating" value="" {{ empty($filters['min_rating']) ? 'checked' : '' }} class="accent-[#8C6314] text-[#8C6314]">
                                    <span>সকল রেটিং</span>
                                </div>
                            </label>
                            @foreach([5 => '৫.০ স্টার', 4 => '৪.০ ও তদূর্ধ্ব', 3 => '৩.০ ও তদূর্ধ্ব'] as $stars => $label)
                                @php
                                    $isSelected = ((int)($filters['min_rating'] ?? 0)) === $stars;
                                @endphp
                                <label class="flex items-center justify-between p-2.5 rounded-xl border cursor-pointer transition {{ $isSelected ? 'border-[#C9A84C] bg-[#FAF5EA] font-bold text-[#181512]' : 'border-[#EBE1CF]/70 hover:border-[#C9A84C]/60 hover:bg-[#FAF8F5] text-[#383025]' }}" style="font-family: 'Hind Siliguri', sans-serif; font-size: 13px;">
                                    <div class="flex items-center gap-2">
                                        <input type="radio" name="min_rating" value="{{ $stars }}" {{ $isSelected ? 'checked' : '' }} class="accent-[#8C6314] text-[#8C6314]">
                                        <span class="flex items-center text-[#E5A812] tracking-tighter text-sm" aria-hidden="true">
                                            @for($s = 1; $s <= 5; $s++)
                                                @if($s <= $stars)
                                                    ★
                                                @else
                                                    <span class="text-gray-300">★</span>
                                                @endif
                                            @endfor
                                        </span>
                                        <span>{{ $label }}</span>
                                    </div>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <!-- Stock Checkbox -->
                    <div class="bb-filter-checkbox-wrap">
                        <label for="mobile-stock-checkbox" class="bb-filter-checkbox-text">
                            শুধুমাত্র স্টকে থাকা বই
                        </label>
                        <input type="checkbox" id="mobile-stock-checkbox" name="stock" value="in_stock"
                               @checked(($filters['stock'] ?? null) === 'in_stock') class="bb-filter-checkbox-input">
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="bb-filter-submit-btn">
                        ফিল্টার প্রয়োগ করুন
                    </button>
                </form>
            </div>
        </div>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Desktop Sort Control
            const sortControl = document.getElementById('category-sort-control');
            const sortValue = document.getElementById('category-sort-value');
            const filterForm = document.getElementById('category-filter-form');

            sortControl?.addEventListener('change', function () {
                if (sortValue) sortValue.value = sortControl.value;
                filterForm?.requestSubmit();
            });

            // Mobile Sort Control
            const mobileSortControl = document.getElementById('mobile-category-sort-control');
            mobileSortControl?.addEventListener('change', function () {
                const url = new URL(window.location.href);
                url.searchParams.set('sort', mobileSortControl.value);
                url.searchParams.delete('page');
                window.location.href = url.toString();
            });

            // Mobile Drawer Controls
            const openDrawerBtn = document.getElementById('open-filter-drawer-btn');
            const closeDrawerBtn = document.getElementById('close-filter-drawer-btn');
            const backdrop = document.getElementById('bb-filter-drawer-backdrop');
            const panel = document.getElementById('bb-filter-drawer-panel');

            function openDrawer() {
                backdrop?.classList.add('is-open');
                panel?.classList.add('is-open');
                document.body.style.overflow = 'hidden';
            }

            function closeDrawer() {
                backdrop?.classList.remove('is-open');
                panel?.classList.remove('is-open');
                document.body.style.overflow = '';
            }

            openDrawerBtn?.addEventListener('click', openDrawer);
            closeDrawerBtn?.addEventListener('click', closeDrawer);
            backdrop?.addEventListener('click', closeDrawer);
        });
    </script>
</x-layouts.app>

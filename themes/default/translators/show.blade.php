<x-layouts.app>
    <main class="mx-auto w-full max-w-[1250px] flex-1 space-y-6 px-4 py-8 sm:px-6 md:px-12">
        <!-- Breadcrumb Navigation -->
        <nav class="bb-product-breadcrumb" aria-label="Breadcrumb" style="margin-bottom: 0;">
            <a href="{{ route('index') }}">হোম</a>
            <span aria-hidden="true">&gt;</span>
            <a href="{{ route('translators.index') }}">অনুবাদকবৃন্দ</a>
            <span aria-hidden="true">&gt;</span>
            <span style="font-weight: 700; color: #181512;" aria-current="page">{{ $translator->name_bn ?: $translator->name }}</span>
        </nav>

        <!-- Translator Bio Card -->
        <section class="bb-translator-hero relative overflow-hidden rounded-2xl border border-[#E8DFD0] bg-white p-6 shadow-xs md:p-8">
            <div class="flex flex-col sm:flex-row items-center sm:items-start gap-6">
                <!-- Avatar -->
                <div class="flex h-24 w-24 sm:h-28 sm:w-28 flex-shrink-0 items-center justify-center overflow-hidden rounded-full border-2 border-[#0284C7] bg-[#F0F9FF] shadow-xs">
                    @if ($translator->photo_url)
                        <img src="{{ $translator->photo_url }}" alt="{{ $translator->name_bn ?: $translator->name }}" class="h-full w-full object-cover" loading="lazy">
                    @else
                        <span style="font-family: 'Hind Siliguri', sans-serif; font-size: 36px; font-weight: 700; color: #0284C7;">
                            {{ mb_substr($translator->name_bn ?: $translator->name, 0, 1) }}
                        </span>
                    @endif
                </div>

                <!-- Info -->
                <div class="flex-1 text-center sm:text-left min-w-0 w-full">
                    <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
                        <div class="space-y-1">
                            <span class="inline-flex items-center gap-1.5 rounded-full border border-[#BAE6FD] bg-[#F0F9FF] px-3 py-0.5 text-xs font-bold text-[#0284C7]">
                                <svg class="h-3.5 w-3.5 text-[#0284C7]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="12" cy="12" r="10"/>
                                    <line x1="2" y1="12" x2="22" y2="12"/>
                                    <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/>
                                </svg>
                                <span>অনুবাদক পরিচিতি</span>
                            </span>
                            <h1 class="font-sans text-2xl sm:text-3xl font-bold text-[#181512] leading-tight pt-1">
                                {{ $translator->name_bn ?: $translator->name }}
                            </h1>
                            @if ($translator->name_bn && $translator->name)
                                <p class="text-xs text-[#8C7E6D] font-medium pt-0.5">
                                    ({{ $translator->name }})
                                </p>
                            @endif
                        </div>

                        <div class="flex flex-col items-center justify-center rounded-2xl border border-[#BAE6FD] bg-[#F0F9FF] px-5 py-3 text-center min-w-[130px] flex-shrink-0 shadow-2xs self-center sm:self-start">
                            <span class="text-xs font-semibold text-[#0284C7]">মোট প্রকাশিত বই</span>
                            <span class="font-sans text-2xl font-black text-[#181512] mt-0.5">{{ number_format($products->total()) }}</span>
                        </div>
                    </div>

                    @if ($translator->bio_bn || $translator->bio)
                        <div class="mt-5 pt-4 border-t border-[#F2ECE1]">
                            <div class="bb-readmore-wrapper">
                                <div class="bb-readmore-content" data-clamp-height="110" style="font-family: 'Hind Siliguri', sans-serif; font-size: 14.5px; color: #4A4033; line-height: 1.8;">
                                    {{ $translator->bio_bn ?: $translator->bio }}
                                    <div class="bb-readmore-fade"></div>
                                </div>
                                <button type="button" class="bb-readmore-btn" aria-expanded="false">
                                    <span>আরও দেখুন</span>
                                    <svg class="bb-readmore-chevron" width="12" height="12" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
                                </button>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </section>

        <!-- Books Section with Sidebar Filter -->
        <section class="space-y-5" style="margin-top: 36px;">
            <div class="bb-section-header">
                <div>
                    <h2 class="bb-section-title">
                        {{ $translator->name_bn ?: $translator->name }}-এর বইসমূহ
                    </h2>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
                <!-- Filter Sidebar (Desktop only) -->
                <aside class="hidden lg:block lg:sticky lg:top-28 lg:col-span-3 h-fit">
                    <div class="bb-filter-aside">
                        <!-- Sidebar Header -->
                        <div class="bb-filter-header">
                            <div class="bb-filter-title">
                                <svg style="width: 16px; height: 16px; color: #8A6315;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path>
                                </svg>
                                <span>ফিল্টার ও অনুসন্ধান</span>
                            </div>
                            <a href="{{ route('translators.show', $translator->slug) }}" class="bb-filter-reset">
                                রিসেট
                            </a>
                        </div>

                        <form id="translator-filter-form"
                              method="GET"
                              action="{{ route('translators.show', $translator->slug) }}">
                            <input type="hidden" name="sort" value="{{ $filters['sort'] ?? 'newest' }}" id="translator-sort-value">
                            <input type="hidden" name="per_page" value="{{ request('per_page', 24) }}">

                            <!-- Search Field -->
                            <div class="bb-filter-group">
                                <label for="translator-book-search" class="bb-filter-label">বইয়ের নাম দিয়ে খুঁজুন</label>
                                <div class="bb-filter-input-wrap">
                                    <input id="translator-book-search"
                                           type="search"
                                           name="search"
                                           value="{{ $filters['search'] ?? '' }}"
                                           maxlength="120"
                                           placeholder="বইয়ের নাম, বিষয়..."
                                           class="bb-filter-input-text">
                                    <svg class="bb-filter-input-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                    </svg>
                                </div>
                            </div>

                            <!-- Original Author Selector -->
                            @if (isset($authors) && count($authors) > 0)
                                <div class="bb-filter-group-bordered">
                                    <label for="translator-author" class="bb-filter-label">মূল লেখক</label>
                                    <select id="translator-author"
                                            name="author"
                                            class="bb-filter-select">
                                        <option value="">সকল মূল লেখক</option>
                                        @foreach ($authors as $auth)
                                            <option value="{{ $auth->slug ?: $auth->id }}" @selected((string)($filters['author'] ?? '') === (string)($auth->slug ?: $auth->id))>
                                                {{ $auth->name_bn ?: $auth->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            @endif

                            <!-- Category Selector -->
                            @if (isset($categories) && count($categories) > 0)
                                <div class="bb-filter-group-bordered">
                                    <label for="translator-category" class="bb-filter-label">বিষয় ও ক্যাটাগরি</label>
                                    <select id="translator-category"
                                            name="category"
                                            class="bb-filter-select">
                                        <option value="">সকল বিষয় ও ক্যাটাগরি</option>
                                        @foreach ($categories as $cat)
                                            <option value="{{ $cat->slug }}" @selected(($filters['category'] ?? '') === $cat->slug)>
                                                {{ $cat->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            @endif

                            <!-- Publisher Selector -->
                            @if (isset($publishers) && count($publishers) > 0)
                                <div class="bb-filter-group-bordered">
                                    <label for="translator-publisher" class="bb-filter-label">প্রকাশনী</label>
                                    <select id="translator-publisher"
                                            name="publisher"
                                            class="bb-filter-select">
                                        <option value="">সকল প্রকাশনী</option>
                                        @foreach ($publishers as $pub)
                                            <option value="{{ $pub->id }}" @selected((string)($filters['publisher'] ?? '') === (string)$pub->id)>
                                                {{ $pub->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            @endif

                            <!-- Price Range Inputs -->
                            <div class="bb-filter-group-bordered">
                                <label class="bb-filter-label">মূল্য পরিসর</label>
                                <div class="bb-filter-price-boxes">
                                    <div class="bb-filter-price-col">
                                        <span class="bb-filter-price-sublabel">সর্বনিম্ন</span>
                                        <div class="bb-filter-price-field-wrap">
                                            <span class="bb-filter-currency-sign">৳</span>
                                            <input type="number"
                                                   name="min_price"
                                                   min="0"
                                                   step="1"
                                                   value="{{ $filters['min_price'] ?? '' }}"
                                                   placeholder="{{ (int) ($priceBounds['min'] ?? 0) }}"
                                                   class="bb-filter-price-input">
                                        </div>
                                    </div>
                                    <div class="bb-filter-price-col">
                                        <span class="bb-filter-price-sublabel">সর্বোচ্চ</span>
                                        <div class="bb-filter-price-field-wrap">
                                            <span class="bb-filter-currency-sign">৳</span>
                                            <input type="number"
                                                   name="max_price"
                                                   min="0"
                                                   step="1"
                                                   value="{{ $filters['max_price'] ?? '' }}"
                                                   placeholder="{{ (int) ($priceBounds['max'] ?? 0) }}"
                                                   class="bb-filter-price-input">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Stock Filter -->
                            <label class="bb-filter-checkbox-wrap">
                                <span class="bb-filter-checkbox-text">শুধু স্টকে থাকা বই</span>
                                <input type="checkbox"
                                       name="stock"
                                       value="in_stock"
                                       @checked(($filters['stock'] ?? null) === 'in_stock')
                                       class="bb-filter-checkbox-input">
                            </label>

                            <!-- Submit Button -->
                            <button type="submit" class="bb-filter-submit-btn">
                                <span>ফিল্টার প্রয়োগ করুন</span>
                            </button>
                        </form>
                    </div>
                </aside>

                <!-- Books Grid & Toolbar -->
                <section class="space-y-5 lg:col-span-9" aria-label="Books">
                    @include('components._catalog-combos-showcase', [
                        'combos' => $featuredCombos ?? collect(),
                        'title' => ($translator->name_bn ?: $translator->name) . '-এর বিশেষ কম্বো ও বক্সসেট প্যাকেজ',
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
                                $activeTranslatorFilterCount = 0;
                                if (filled(request('search'))) $activeTranslatorFilterCount++;
                                if (filled(request('author'))) $activeTranslatorFilterCount++;
                                if (filled(request('category'))) $activeTranslatorFilterCount++;
                                if (filled(request('publisher'))) $activeTranslatorFilterCount++;
                                if (filled(request('min_price'))) $activeTranslatorFilterCount++;
                                if (filled(request('max_price'))) $activeTranslatorFilterCount++;
                                if (request('stock') === 'in_stock') $activeTranslatorFilterCount++;
                            @endphp
                            @if ($activeTranslatorFilterCount > 0)
                                <span class="bb-filter-count-badge">{{ $activeTranslatorFilterCount }}</span>
                            @endif
                        </button>

                        <div class="bb-catalog-mobile-sort-wrap">
                            <select id="mobile-translator-sort-control" class="bb-catalog-mobile-sort-select" aria-label="বই সাজান">
                                <option value="newest" @selected(($filters['sort'] ?? '') === 'newest')>নতুন প্রকাশিত</option>
                                <option value="price_asc" @selected(($filters['sort'] ?? '') === 'price_asc')>মূল্য: কম থেকে বেশি</option>
                                <option value="price_desc" @selected(($filters['sort'] ?? '') === 'price_desc')>মূল্য: বেশি থেকে কম</option>
                                <option value="name_asc" @selected(($filters['sort'] ?? '') === 'name_asc')>নাম: অ থেকে হ</option>
                            </select>
                        </div>
                    </div>

                    <!-- Sort and Counter Bar -->
                    <div class="bb-catalog-toolbar">
                        <p class="bb-catalog-counter">
                            মোট <strong>{{ $products->total() }}</strong> টি বই পাওয়া গেছে
                        </p>
                        <div class="bb-catalog-controls">
                            <div class="bb-catalog-select-wrap">
                                <label for="translator-catalog-sort" class="bb-catalog-label">সাজান:</label>
                                <select id="translator-catalog-sort"
                                        class="bb-catalog-select"
                                        onchange="document.getElementById('translator-sort-value').value=this.value; document.getElementById('translator-filter-form').submit();">
                                    <option value="newest" @selected(($filters['sort'] ?? '') === 'newest')>নতুন প্রকাশিত</option>
                                    <option value="price_asc" @selected(($filters['sort'] ?? '') === 'price_asc')>মূল্য: কম থেকে বেশি</option>
                                    <option value="price_desc" @selected(($filters['sort'] ?? '') === 'price_desc')>মূল্য: বেশি থেকে কম</option>
                                    <option value="name_asc" @selected(($filters['sort'] ?? '') === 'name_asc')>নাম: অ থেকে হ</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    @if ($products->isNotEmpty())
                        <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-3 xl:grid-cols-4" style="column-gap: 16px; row-gap: 28px;">
                            @foreach ($products as $product)
                                @include('components._product-card', ['product' => $product])
                            @endforeach
                        </div>

                        @if ($products->hasPages())
                            <div class="rounded-2xl border border-[#EBE1CF] bg-white p-3.5 shadow-xs" style="margin-top: 24px;">
                                {{ $products->onEachSide(1)->links('components.pagination') }}
                            </div>
                        @endif
                    @else
                        <div class="rounded-2xl border border-dashed border-[#E6D7B8] bg-white px-6 py-16 text-center">
                            <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-full bg-[#FAF5EA] text-[#8C6314]">
                                <svg class="h-6 w-6 text-[#8C6314]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
                                    <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>
                                </svg>
                            </div>
                            <h2 class="font-sans text-base font-bold text-[#181512]">ফিল্টারের সাথে মিলে এমন কোনো বই পাওয়া যায়নি</h2>
                            <p class="mt-1 text-xs text-[#8C7E6D]">অন্য কোনো মূল লেখক, বিষয় বা মূল্য ফিল্টার দিয়ে চেষ্টা করুন।</p>
                            <a href="{{ route('translators.show', $translator->slug) }}"
                               class="mt-4 inline-flex rounded-full bg-[#181512] text-[#E8C96A] border border-[#C9A84C]/40 px-5 py-2 text-xs font-bold transition hover:bg-[#C9A84C] hover:text-[#12100E]" style="text-decoration: none;">
                                ফিল্টার রিসেট করুন
                            </a>
                        </div>
                    @endif
                </section>
            </div>
        </section>

        <!-- Mobile Filter Drawer Backdrop & Panel -->
        <div id="bb-filter-drawer-backdrop" class="bb-filter-drawer-backdrop" aria-hidden="true"></div>
        <div id="bb-filter-drawer-panel" class="bb-filter-drawer-panel" role="dialog" aria-modal="true" aria-labelledby="bb-drawer-heading">
            <div class="bb-filter-drawer-header">
                <h3 id="bb-drawer-heading" class="bb-filter-drawer-title">
                    <svg class="h-4 w-4 text-[#8C6314]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <line x1="4" y1="21" x2="4" y2="14"/><line x1="4" y1="10" x2="4" y2="3"/>
                        <line x1="12" y1="21" x2="12" y2="12"/><line x1="12" y1="8" x2="12" y2="3"/>
                        <line x1="20" y1="21" x2="20" y2="16"/><line x1="20" y1="12" x2="20" y2="3"/>
                    </svg>
                    <span>ফিল্টার ও অনুসন্ধান</span>
                </h3>
                <div class="flex items-center gap-3">
                    <a href="{{ route('translators.show', $translator->slug) }}" class="bb-filter-reset">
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
                <form id="mobile-translator-filter-form" method="GET" action="{{ route('translators.show', $translator->slug) }}" class="flex flex-col gap-4">
                    <input type="hidden" name="sort" value="{{ $filters['sort'] ?? 'newest' }}" id="mobile-translator-filter-sort-value">
                    <input type="hidden" name="per_page" value="{{ request('per_page', 24) }}">

                    <!-- Search Field -->
                    <div class="bb-filter-group">
                        <label for="mobile-translator-book-search" class="bb-filter-label">বইয়ের নাম দিয়ে খুঁজুন</label>
                        <div class="bb-filter-input-wrap">
                            <input id="mobile-translator-book-search"
                                   type="search"
                                   name="search"
                                   value="{{ $filters['search'] ?? '' }}"
                                   maxlength="120"
                                   placeholder="বইয়ের নাম, বিষয়..."
                                   class="bb-filter-input-text">
                            <svg class="bb-filter-input-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </div>
                    </div>

                    <!-- Author Selector -->
                    @if (isset($authors) && count($authors) > 0)
                        <div class="bb-filter-group-bordered">
                            <label for="mobile-translator-author" class="bb-filter-label">মূল লেখক</label>
                            <select id="mobile-translator-author" name="author" class="bb-filter-select">
                                <option value="">সকল মূল লেখক</option>
                                @foreach ($authors as $auth)
                                    <option value="{{ $auth->slug ?: $auth->id }}" @selected((string)($filters['author'] ?? '') === (string)($auth->slug ?: $auth->id))>
                                        {{ $auth->name_bn ?: $auth->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    @endif

                    <!-- Category Selector -->
                    @if (isset($categories) && count($categories) > 0)
                        <div class="bb-filter-group-bordered">
                            <label for="mobile-translator-category" class="bb-filter-label">বিষয় ও ক্যাটাগরি</label>
                            <select id="mobile-translator-category" name="category" class="bb-filter-select">
                                <option value="">সকল বিষয় ও ক্যাটাগরি</option>
                                @foreach ($categories as $cat)
                                    <option value="{{ $cat->slug }}" @selected(($filters['category'] ?? '') === $cat->slug)>
                                        {{ $cat->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    @endif

                    <!-- Publisher Selector -->
                    @if (isset($publishers) && count($publishers) > 0)
                        <div class="bb-filter-group-bordered">
                            <label for="mobile-translator-publisher" class="bb-filter-label">প্রকাশনী</label>
                            <select id="mobile-translator-publisher" name="publisher" class="bb-filter-select">
                                <option value="">সকল প্রকাশনী</option>
                                @foreach ($publishers as $pub)
                                    <option value="{{ $pub->id }}" @selected((string)($filters['publisher'] ?? '') === (string)$pub->id)>
                                        {{ $pub->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    @endif

                    <!-- Price Filter -->
                    <div class="bb-filter-group-bordered">
                        <label class="bb-filter-label">মূল্য পরিসর</label>
                        <div class="bb-filter-price-boxes">
                            <div class="bb-filter-price-col">
                                <span class="bb-filter-price-sublabel">সর্বনিম্ন</span>
                                <div class="bb-filter-price-field-wrap">
                                    <span class="bb-filter-currency-sign">৳</span>
                                    <input type="number" name="min_price" min="0" step="1"
                                           value="{{ old('min_price', $filters['min_price'] ?? '') }}"
                                           placeholder="{{ (int) ($priceBounds['min'] ?? 0) }}"
                                           class="bb-filter-price-input">
                                </div>
                            </div>
                            <div class="bb-filter-price-col">
                                <span class="bb-filter-price-sublabel">সর্বোচ্চ</span>
                                <div class="bb-filter-price-field-wrap">
                                    <span class="bb-filter-currency-sign">৳</span>
                                    <input type="number" name="max_price" min="0" step="1"
                                           value="{{ old('max_price', $filters['max_price'] ?? '') }}"
                                           placeholder="{{ (int) ($priceBounds['max'] ?? 0) }}"
                                           class="bb-filter-price-input">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Stock Checkbox -->
                    <div class="bb-filter-checkbox-wrap">
                        <label for="mobile-translator-stock-checkbox" class="bb-filter-checkbox-text">
                            শুধুমাত্র স্টকে থাকা বই
                        </label>
                        <input type="checkbox" id="mobile-translator-stock-checkbox" name="stock" value="in_stock"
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
        // Mobile Sort Control
        const mobileSortControl = document.getElementById('mobile-translator-sort-control');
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

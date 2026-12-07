<x-layouts.app>
    @php
        $selectedCategoryName = $selectedCategory['name'] ?? null;
        $pageTitle = $selectedCategoryName ?: 'সকল বই ও পণ্য';
    @endphp

    <main class="mx-auto w-full max-w-[1250px] flex-1 space-y-6 px-4 py-8 sm:px-6 md:px-12">
        <!-- Breadcrumbs -->
        <nav class="flex items-center space-x-2 text-[13px] font-semibold text-[#6B5E50] mb-2" aria-label="Breadcrumb">
            <a href="{{ route('index') }}" class="hover:text-[#9A7318] transition-colors" style="text-decoration: none;">হোম</a>
            <span class="text-[#C4B7A6]">/</span>
            <span class="font-bold text-[#181512]">{{ $pageTitle }}</span>
        </nav>

        <!-- Signature Section Header -->
        <div class="bb-section-header" style="margin-bottom: 24px;">
            <div class="flex flex-wrap items-center gap-3">
                <h1 class="bb-section-title" style="margin-bottom: 0; font-size: 26px;">
                    {{ $pageTitle }}
                </h1>
                <span class="inline-flex items-center text-[12px] font-bold text-[#8A6315] bg-[#FAF5EA] border border-[#E6D7B8] px-3.5 py-1 rounded-full shadow-2xs">
                    মোট {{ number_format($products->total()) }}টি পণ্য
                </span>
            </div>
        </div>

        @if ($errors->any())
            <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-xs text-red-700" role="alert">
                <p class="font-bold">ফিল্টার তথ্য সঠিক নয়:</p>
                <ul class="mt-1 list-disc space-y-1 pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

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
                        <a href="{{ route('products.index') }}" class="bb-filter-reset">
                            রিসেট
                        </a>
                    </div>

                    <form id="product-filter-form"
                          method="GET"
                          action="{{ route('products.index') }}">
                        <input type="hidden" name="sort" value="{{ $filters['sort'] ?? 'newest' }}" id="product-sort-value">
                        <input type="hidden" name="per_page" value="{{ $perPage }}" id="product-per-page-value">

                        <!-- Search Field -->
                        <div class="bb-filter-group">
                            <label for="product-search" class="bb-filter-label">বই বা পণ্য খুঁজুন</label>
                            <div class="bb-filter-input-wrap">
                                <input id="product-search"
                                       type="search"
                                       name="search"
                                       value="{{ $filters['search'] ?? '' }}"
                                       maxlength="120"
                                       placeholder="বইয়ের নাম, লেখক..."
                                       class="bb-filter-input-text">
                                <svg class="bb-filter-input-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                            </div>
                        </div>

                        <!-- Category Selector -->
                        <div class="bb-filter-group-bordered">
                            <label for="product-category" class="bb-filter-label">ক্যাটাগরি</label>
                            <select id="product-category"
                                    name="category"
                                    class="bb-filter-select">
                                <option value="">সকল ক্যাটাগরি</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category['slug'] }}"
                                            @selected(($filters['category'] ?? null) === $category['slug'])>
                                        {{ $category['label'] }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Price Range Slider -->
                        <div class="bb-filter-group-bordered">
                            <div class="bb-filter-price-header">
                                <label class="bb-filter-label" style="margin-bottom: 0;">মূল্য পরিসর</label>
                                <span id="bb-price-display" class="bb-filter-price-badge">
                                    ৳ {{ number_format((float) ($filters['min_price'] ?? $priceBounds['min']), 0) }} – ৳ {{ number_format((float) ($filters['max_price'] ?? $priceBounds['max']), 0) }}
                                </span>
                            </div>

                            <!-- Dual Range Slider Container -->
                            <div class="bb-range-slider-wrap">
                                <div class="bb-range-track"></div>
                                <div id="bb-range-highlight" class="bb-range-highlight"></div>
                                <input type="range"
                                       id="bb-range-min"
                                       min="{{ (int) $priceBounds['min'] }}"
                                       max="{{ (int) $priceBounds['max'] }}"
                                       value="{{ (int) ($filters['min_price'] ?? $priceBounds['min']) }}"
                                       step="1"
                                       class="bb-range-input">
                                <input type="range"
                                       id="bb-range-max"
                                       min="{{ (int) $priceBounds['min'] }}"
                                       max="{{ (int) $priceBounds['max'] }}"
                                       value="{{ (int) ($filters['max_price'] ?? $priceBounds['max']) }}"
                                       step="1"
                                       class="bb-range-input">
                            </div>

                            <!-- Dual Input Boxes Below Slider -->
                            <div class="bb-filter-price-boxes">
                                <div class="bb-filter-price-col">
                                    <span class="bb-filter-price-sublabel">সর্বনিম্ন (Min)</span>
                                    <div class="bb-filter-price-field-wrap">
                                        <span class="bb-filter-currency-sign">৳</span>
                                        <input type="number"
                                               id="bb-input-min"
                                               name="min_price"
                                               min="{{ (int) $priceBounds['min'] }}"
                                               max="{{ (int) $priceBounds['max'] }}"
                                               value="{{ $filters['min_price'] ?? '' }}"
                                               placeholder="{{ (int) $priceBounds['min'] }}"
                                               class="bb-filter-price-input">
                                    </div>
                                </div>

                                <div class="bb-filter-price-col">
                                    <span class="bb-filter-price-sublabel">সর্বোচ্চ (Max)</span>
                                    <div class="bb-filter-price-field-wrap">
                                        <span class="bb-filter-currency-sign">৳</span>
                                        <input type="number"
                                               id="bb-input-max"
                                               name="max_price"
                                               min="{{ (int) $priceBounds['min'] }}"
                                               max="{{ (int) $priceBounds['max'] }}"
                                               value="{{ $filters['max_price'] ?? '' }}"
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

                        <!-- Stock Filter -->
                        <label class="bb-filter-checkbox-wrap">
                            <span class="bb-filter-checkbox-text">শুধু স্টকে থাকা পণ্য</span>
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

            <!-- Product Grid & Toolbar -->
            <section class="space-y-5 lg:col-span-9" aria-label="Products">
                <!-- Mobile Action Toolbar (Filter Trigger + Sort Selector) -->
                @php
                    $activeProductsFilterCount = 0;
                    if (filled($filters['search'] ?? null)) $activeProductsFilterCount++;
                    if (filled($filters['category'] ?? null)) $activeProductsFilterCount++;
                    if (filled($filters['min_price'] ?? null)) $activeProductsFilterCount++;
                    if (filled($filters['max_price'] ?? null)) $activeProductsFilterCount++;
                    if (($filters['stock'] ?? null) === 'in_stock') $activeProductsFilterCount++;
                    if (filled($filters['min_rating'] ?? null)) $activeProductsFilterCount++;
                @endphp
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
                        <span>ফিল্টার ও অনুসন্ধান</span>
                        @if ($activeProductsFilterCount > 0)
                            <span class="bb-filter-count-badge">{{ $activeProductsFilterCount }}</span>
                        @endif
                    </button>

                    <div class="bb-catalog-mobile-sort-wrap">
                        <select id="mobile-product-sort-control" class="bb-catalog-mobile-sort-select" aria-label="পণ্য সাজান">
                            <option value="newest" @selected(($filters['sort'] ?? 'newest') === 'newest')>নতুন প্রকাশিত</option>
                            <option value="rating_desc" @selected(($filters['sort'] ?? null) === 'rating_desc')>সর্বোচ্চ রেটিং ও রিভিউ</option>
                            <option value="price_asc" @selected(($filters['sort'] ?? null) === 'price_asc')>মূল্য: কম থেকে বেশি</option>
                            <option value="price_desc" @selected(($filters['sort'] ?? null) === 'price_desc')>মূল্য: বেশি থেকে কম</option>
                            <option value="name_asc" @selected(($filters['sort'] ?? null) === 'name_asc')>নামের বর্ণানুসারে (A–Z)</option>
                        </select>
                    </div>
                </div>

                <!-- Sort and Pagination Bar (Desktop) -->
                <div class="bb-catalog-toolbar hidden lg:flex">
                    <p class="bb-catalog-counter">
                        <strong>{{ number_format($products->firstItem() ?? 0) }}–{{ number_format($products->lastItem() ?? 0) }}</strong>
                        এর মধ্যে মোট <span class="highlight">{{ number_format($products->total()) }}টি বই ও পণ্য</span>
                    </p>

                    <div class="bb-catalog-controls">
                        <label class="bb-catalog-control-group">
                            <span class="bb-catalog-control-label">প্রতি পেজে:</span>
                            <select id="product-per-page-control" class="bb-catalog-select">
                                @foreach ([12, 24, 36, 48] as $size)
                                    <option value="{{ $size }}" @selected($perPage === $size)>{{ $size }}টি</option>
                                @endforeach
                            </select>
                        </label>

                        <label class="bb-catalog-control-group">
                            <span class="bb-catalog-control-label">সাজান:</span>
                            <select id="product-sort-control" class="bb-catalog-select">
                                <option value="newest" @selected(($filters['sort'] ?? 'newest') === 'newest')>নতুন প্রকাশিত (Newest)</option>
                                <option value="rating_desc" @selected(($filters['sort'] ?? null) === 'rating_desc')>সর্বোচ্চ রেটিং ও রিভিউ</option>
                                <option value="price_asc" @selected(($filters['sort'] ?? null) === 'price_asc')>মূল্য: কম থেকে বেশি</option>
                                <option value="price_desc" @selected(($filters['sort'] ?? null) === 'price_desc')>মূল্য: বেশি থেকে কম</option>
                                <option value="name_asc" @selected(($filters['sort'] ?? null) === 'name_asc')>নামের বর্ণানুসারে (A–Z)</option>
                            </select>
                        </label>
                    </div>
                </div>

                <!-- Products Grid -->
                @if ($products->isNotEmpty())
                    <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-3 sm:gap-4.5">
                        @foreach ($products as $product)
                            @include('components._product-card', ['product' => $product])
                        @endforeach
                    </div>
                @else
                    <div class="rounded-2xl border border-dashed border-[#E6D7B8] bg-white px-6 py-16 text-center">
                        <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-full bg-[#FAF5EA] text-[#8C6314]">
                            <svg class="h-6 w-6 text-[#8C6314]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
                        </div>
                        <h2 class="font-sans text-base font-bold text-[#181512]">কোনো পণ্য পাওয়া যায়নি</h2>
                        <p class="mt-1 text-xs text-[#7A6C5B]">ফিল্টার পরিবর্তন করে আবার চেষ্টা করুন।</p>
                        <a href="{{ route('products.index') }}"
                           class="mt-4 inline-flex rounded-full bg-[#181512] text-[#E8C96A] border border-[#C9A84C]/40 px-5 py-2 text-xs font-bold transition hover:bg-[#C9A84C] hover:text-[#12100E]" style="text-decoration: none;">
                            সব পণ্য দেখুন
                        </a>
                    </div>
                @endif

                <!-- Pagination -->
                @if ($products->hasPages())
                    <div class="rounded-2xl border border-[#EBE1CF] bg-white p-3.5 shadow-xs">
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
                    <span>ফিল্টার ও অনুসন্ধান</span>
                </h3>
                <div class="flex items-center gap-3">
                    <a href="{{ route('products.index') }}" class="bb-filter-reset">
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
                <form id="mobile-product-filter-form"
                      method="GET"
                      action="{{ route('products.index') }}"
                      class="flex flex-col gap-4">
                    <input type="hidden" name="sort" value="{{ $filters['sort'] ?? 'newest' }}" id="mobile-product-sort-value">
                    <input type="hidden" name="per_page" value="{{ $perPage }}">

                    <!-- Search Field -->
                    <div class="bb-filter-group">
                        <label for="mobile-product-search" class="bb-filter-label">বই বা পণ্য খুঁজুন</label>
                        <div class="bb-filter-input-wrap">
                            <input id="mobile-product-search"
                                   type="search"
                                   name="search"
                                   value="{{ $filters['search'] ?? '' }}"
                                   maxlength="120"
                                   placeholder="বইয়ের নাম, লেখক..."
                                   class="bb-filter-input-text">
                            <svg class="bb-filter-input-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </div>
                    </div>

                    <!-- Category Selector -->
                    <div class="bb-filter-group-bordered">
                        <label for="mobile-product-category" class="bb-filter-label">ক্যাটাগরি</label>
                        <select id="mobile-product-category"
                                name="category"
                                class="bb-filter-select">
                            <option value="">সকল ক্যাটাগরি</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category['slug'] }}"
                                        @selected(($filters['category'] ?? null) === $category['slug'])>
                                    {{ $category['label'] }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Price Range -->
                    <div class="bb-filter-group-bordered">
                        <label class="bb-filter-label">মূল্য পরিসর</label>
                        <div class="bb-filter-price-boxes">
                            <div class="bb-filter-price-col">
                                <span class="bb-filter-price-sublabel">সর্বনিম্ন (Min)</span>
                                <div class="bb-filter-price-field-wrap">
                                    <span class="bb-filter-currency-sign">৳</span>
                                    <input type="number"
                                           name="min_price"
                                           min="{{ (int) $priceBounds['min'] }}"
                                           max="{{ (int) $priceBounds['max'] }}"
                                           value="{{ $filters['min_price'] ?? '' }}"
                                           placeholder="{{ (int) $priceBounds['min'] }}"
                                           class="bb-filter-price-input">
                                </div>
                            </div>
                            <div class="bb-filter-price-col">
                                <span class="bb-filter-price-sublabel">সর্বোচ্চ (Max)</span>
                                <div class="bb-filter-price-field-wrap">
                                    <span class="bb-filter-currency-sign">৳</span>
                                    <input type="number"
                                           name="max_price"
                                           min="{{ (int) $priceBounds['min'] }}"
                                           max="{{ (int) $priceBounds['max'] }}"
                                           value="{{ $filters['max_price'] ?? '' }}"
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

                    <!-- Stock Filter -->
                    <label class="bb-filter-checkbox-wrap">
                        <span class="bb-filter-checkbox-text">শুধু স্টকে থাকা পণ্য</span>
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
        </div>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const filterForm = document.getElementById('product-filter-form');
            const sortControl = document.getElementById('product-sort-control');
            const sortValue = document.getElementById('product-sort-value');
            const perPageControl = document.getElementById('product-per-page-control');
            const perPageValue = document.getElementById('product-per-page-value');

            sortControl?.addEventListener('change', function () {
                sortValue.value = sortControl.value;
                filterForm.requestSubmit();
            });

            perPageControl?.addEventListener('change', function () {
                perPageValue.value = perPageControl.value;
                filterForm.requestSubmit();
            });

            // Dual Range Slider Synchronization
            const rangeMin = document.getElementById('bb-range-min');
            const rangeMax = document.getElementById('bb-range-max');
            const inputMin = document.getElementById('bb-input-min');
            const inputMax = document.getElementById('bb-input-max');
            const highlight = document.getElementById('bb-range-highlight');
            const priceDisplay = document.getElementById('bb-price-display');

            if (rangeMin && rangeMax && highlight) {
                const minBound = parseFloat(rangeMin.min);
                const maxBound = parseFloat(rangeMax.max);
                const totalRange = maxBound - minBound || 1;

                function updateRangeSlider() {
                    let valMin = parseFloat(rangeMin.value);
                    let valMax = parseFloat(rangeMax.value);

                    if (valMin > valMax) {
                        valMin = valMax;
                        rangeMin.value = valMin;
                    }

                    const leftPercent = Math.max(0, Math.min(100, ((valMin - minBound) / totalRange) * 100));
                    const rightPercent = Math.max(0, Math.min(100, ((maxBound - valMax) / totalRange) * 100));

                    highlight.style.left = leftPercent + '%';
                    highlight.style.right = rightPercent + '%';

                    if (inputMin) inputMin.value = Math.round(valMin);
                    if (inputMax) inputMax.value = Math.round(valMax);
                    if (priceDisplay) {
                        priceDisplay.textContent = '৳ ' + Math.round(valMin).toLocaleString() + ' – ৳ ' + Math.round(valMax).toLocaleString();
                    }
                }

                rangeMin.addEventListener('input', function () {
                    if (parseFloat(rangeMin.value) > parseFloat(rangeMax.value)) {
                        rangeMin.value = rangeMax.value;
                    }
                    updateRangeSlider();
                });

                rangeMax.addEventListener('input', function () {
                    if (parseFloat(rangeMax.value) < parseFloat(rangeMin.value)) {
                        rangeMax.value = rangeMin.value;
                    }
                    updateRangeSlider();
                });

                inputMin?.addEventListener('change', function () {
                    let val = parseFloat(inputMin.value) || minBound;
                    val = Math.max(minBound, Math.min(val, parseFloat(rangeMax.value)));
                    rangeMin.value = val;
                    updateRangeSlider();
                });

                inputMax?.addEventListener('change', function () {
                    let val = parseFloat(inputMax.value) || maxBound;
                    val = Math.min(maxBound, Math.max(val, parseFloat(rangeMin.value)));
                    rangeMax.value = val;
                    updateRangeSlider();
                });

                updateRangeSlider();
            }

            // Mobile Filter Drawer Controls
            const openDrawerBtn = document.getElementById('open-filter-drawer-btn');
            const closeDrawerBtn = document.getElementById('close-filter-drawer-btn');
            const drawerBackdrop = document.getElementById('bb-filter-drawer-backdrop');
            const drawerPanel = document.getElementById('bb-filter-drawer-panel');

            function openDrawer() {
                drawerBackdrop?.classList.add('is-open');
                drawerPanel?.classList.add('is-open');
                document.body.style.overflow = 'hidden';
            }

            function closeDrawer() {
                drawerBackdrop?.classList.remove('is-open');
                drawerPanel?.classList.remove('is-open');
                document.body.style.overflow = '';
            }

            openDrawerBtn?.addEventListener('click', openDrawer);
            closeDrawerBtn?.addEventListener('click', closeDrawer);
            drawerBackdrop?.addEventListener('click', closeDrawer);

            // Mobile Sort Control
            const mobileSortControl = document.getElementById('mobile-product-sort-control');
            mobileSortControl?.addEventListener('change', function () {
                const url = new URL(window.location.href);
                url.searchParams.set('sort', mobileSortControl.value);
                url.searchParams.delete('page');
                window.location.href = url.toString();
            });
        });
    </script>
</x-layouts.app>

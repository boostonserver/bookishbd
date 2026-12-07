<x-layouts.app>
    <main class="mx-auto w-full max-w-[1250px] flex-1 space-y-7 px-4 py-8 sm:px-6 md:px-12">
        <header class="space-y-2 border-b border-[#EBE1CF] pb-5">
            <span class="text-xs font-extrabold uppercase tracking-wider text-[#8C6314]">Search Results</span>
            <h1 class="font-sans text-2xl sm:text-3xl font-bold text-[#181512]">
                {{ $search !== '' ? '“'.$search.'” এর ফলাফল' : 'সকল প্রকাশিত বই ও পণ্য' }}
            </h1>
            <p class="text-xs sm:text-sm text-gray-500">{{ number_format($products->total()) }} টি বই ও পণ্য পাওয়া গেছে।</p>
        </header>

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
                        <a href="{{ route('search', ['q' => $search]) }}" class="bb-filter-reset">
                            রিসেট
                        </a>
                    </div>

                    <form id="search-filter-form"
                          method="GET"
                          action="{{ route('search') }}">
                        <input type="hidden" name="sort" value="{{ $filters['sort'] ?? 'newest' }}" id="search-sort-value">
                        <input type="hidden" name="per_page" value="{{ request('per_page', 24) }}">

                        <!-- Keyword Search Field -->
                        <div class="bb-filter-group">
                            <label for="search-keyword" class="bb-filter-label">অনুসন্ধান কি-ওয়ার্ড</label>
                            <div class="bb-filter-input-wrap">
                                <input id="search-keyword"
                                       type="search"
                                       name="q"
                                       value="{{ $search }}"
                                       maxlength="120"
                                       placeholder="বইয়ের নাম, SKU, লেখক..."
                                       class="bb-filter-input-text">
                                <svg class="bb-filter-input-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                            </div>
                        </div>

                        <!-- Category Selector -->
                        @if (isset($categories) && count($categories) > 0)
                            <div class="bb-filter-group-bordered">
                                <label for="search-category" class="bb-filter-label">বিষয় ও ক্যাটাগরি</label>
                                <select id="search-category"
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

            <!-- Results Section -->
            <section class="space-y-5 lg:col-span-9" aria-label="Search Results">
                <!-- Mobile Action Toolbar (Filter Trigger + Sort Selector) -->
                @php
                    $activeSearchFilterCount = 0;
                    if (filled($filters['category'] ?? null)) $activeSearchFilterCount++;
                    if (filled($filters['min_price'] ?? null)) $activeSearchFilterCount++;
                    if (filled($filters['max_price'] ?? null)) $activeSearchFilterCount++;
                    if (($filters['stock'] ?? null) === 'in_stock') $activeSearchFilterCount++;
                    if (filled($filters['min_rating'] ?? null)) $activeSearchFilterCount++;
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
                        <span>ফিল্টার</span>
                        @if ($activeSearchFilterCount > 0)
                            <span class="bb-filter-count-badge">{{ $activeSearchFilterCount }}</span>
                        @endif
                    </button>

                    <div class="bb-catalog-mobile-sort-wrap">
                        <select id="mobile-search-sort-control" class="bb-catalog-mobile-sort-select" aria-label="ফলাফল সাজান">
                            <option value="newest" @selected(($filters['sort'] ?? '') === 'newest')>নতুন প্রকাশিত</option>
                            <option value="rating_desc" @selected(($filters['sort'] ?? '') === 'rating_desc')>সর্বোচ্চ রেটিং ও রিভিউ</option>
                            <option value="price_asc" @selected(($filters['sort'] ?? '') === 'price_asc')>মূল্য: কম থেকে বেশি</option>
                            <option value="price_desc" @selected(($filters['sort'] ?? '') === 'price_desc')>মূল্য: বেশি থেকে কম</option>
                            <option value="name_asc" @selected(($filters['sort'] ?? '') === 'name_asc')>নাম: অ থেকে হ</option>
                        </select>
                    </div>
                </div>

                @if (($matchingPublishers->isNotEmpty() || $matchingAuthors->isNotEmpty()) && $search !== '')
                    <div class="space-y-4 rounded-2xl border border-[#EBE1CF] bg-gradient-to-br from-[#FAF5EA] to-[#F5ECE0] p-4 sm:p-5 shadow-xs">
                        @if ($matchingPublishers->isNotEmpty())
                            <div>
                                <div class="mb-3 flex items-center justify-between">
                                    <div class="flex items-center gap-2">
                                        <div class="flex h-7 w-7 items-center justify-center rounded-lg bg-[#C9A84C]/15 text-[#8C6314]">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                            </svg>
                                        </div>
                                        <h2 class="font-sans text-sm font-bold text-[#181512]">সম্পর্কিত প্রকাশনী ({{ $matchingPublishers->count() }} টি)</h2>
                                    </div>
                                    <a href="{{ route('publishers.index') }}" class="text-[11px] font-bold text-[#8C6314] hover:underline">সকল প্রকাশনী →</a>
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3">
                                    @foreach ($matchingPublishers as $pub)
                                        <a href="{{ route('publishers.show', $pub->id) }}" class="flex items-center justify-between gap-3 rounded-xl border border-[#E8DCC9] bg-white p-3 shadow-2xs hover:border-[#C9A84C] hover:shadow-xs transition group" style="text-decoration: none;">
                                            <div class="flex items-center gap-3 min-w-0">
                                                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-[#FAF5EA] border border-[#EBE1CF] overflow-hidden text-[#8C6314]">
                                                    @if ($pub->photo_url)
                                                        <img src="{{ $pub->photo_url }}" alt="{{ $pub->name }}" class="h-full w-full object-cover">
                                                    @else
                                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                                        </svg>
                                                    @endif
                                                </div>
                                                <div class="min-w-0">
                                                    <h3 class="font-sans text-xs font-bold text-[#181512] truncate group-hover:text-[#8C6314] transition">{{ $pub->name }}</h3>
                                                    <span class="text-[10.5px] text-[#8C7E6D]">{{ $pub->products_count }} টি বই প্রকাশিত</span>
                                                </div>
                                            </div>
                                            <svg class="h-4 w-4 text-[#8C6314] shrink-0 group-hover:translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M9 5l7 7-7 7"/>
                                            </svg>
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        @if ($matchingAuthors->isNotEmpty())
                            <div class="{{ $matchingPublishers->isNotEmpty() ? 'pt-3 border-t border-[#EBE1CF]/60' : '' }}">
                                <div class="mb-3 flex items-center justify-between">
                                    <div class="flex items-center gap-2">
                                        <div class="flex h-7 w-7 items-center justify-center rounded-lg bg-[#C9A84C]/15 text-[#8C6314]">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                                            </svg>
                                        </div>
                                        <h2 class="font-sans text-sm font-bold text-[#181512]">সম্পর্কিত লেখক ({{ $matchingAuthors->count() }} জন)</h2>
                                    </div>
                                    <a href="{{ route('authors.index') }}" class="text-[11px] font-bold text-[#8C6314] hover:underline">সকল লেখক →</a>
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3">
                                    @foreach ($matchingAuthors as $auth)
                                        <a href="{{ route('authors.show', $auth->slug ?? $auth->id) }}" class="flex items-center justify-between gap-3 rounded-xl border border-[#E8DCC9] bg-white p-3 shadow-2xs hover:border-[#C9A84C] hover:shadow-xs transition group" style="text-decoration: none;">
                                            <div class="flex items-center gap-3 min-w-0">
                                                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-[#FAF5EA] border border-[#EBE1CF] overflow-hidden text-[#8C6314]">
                                                    @if ($auth->photo_url)
                                                        <img src="{{ $auth->photo_url }}" alt="{{ $auth->name }}" class="h-full w-full object-cover rounded-full">
                                                    @else
                                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                                        </svg>
                                                    @endif
                                                </div>
                                                <div class="min-w-0">
                                                    <h3 class="font-sans text-xs font-bold text-[#181512] truncate group-hover:text-[#8C6314] transition">{{ $auth->name_bn ?: $auth->name }}</h3>
                                                    <span class="text-[10.5px] text-[#8C7E6D]">{{ $auth->products_count }} টি বই পাওয়া গেছে</span>
                                                </div>
                                            </div>
                                            <svg class="h-4 w-4 text-[#8C6314] shrink-0 group-hover:translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M9 5l7 7-7 7"/>
                                            </svg>
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                @endif

                <!-- Sort and Counter Bar (Desktop) -->
                <div class="bb-catalog-toolbar hidden lg:flex">
                    <p class="bb-catalog-counter">
                        মোট <strong>{{ $products->total() }}</strong> টি ফলাফল পাওয়া গেছে
                    </p>
                    <div class="bb-catalog-controls">
                        <div class="bb-catalog-select-wrap">
                            <label for="search-catalog-sort" class="bb-catalog-label">সাজান:</label>
                            <select id="search-catalog-sort"
                                    class="bb-catalog-select"
                                    onchange="document.getElementById('search-sort-value').value=this.value; document.getElementById('search-filter-form').submit();">
                                <option value="newest" @selected(($filters['sort'] ?? '') === 'newest')>নতুন প্রকাশিত</option>
                                <option value="rating_desc" @selected(($filters['sort'] ?? '') === 'rating_desc')>সর্বোচ্চ রেটিং ও রিভিউ</option>
                                <option value="price_asc" @selected(($filters['sort'] ?? '') === 'price_asc')>মূল্য: কম থেকে বেশি</option>
                                <option value="price_desc" @selected(($filters['sort'] ?? '') === 'price_desc')>মূল্য: বেশি থেকে কম</option>
                                <option value="name_asc" @selected(($filters['sort'] ?? '') === 'name_asc')>নাম: অ থেকে হ</option>
                            </select>
                        </div>
                    </div>
                </div>

                @if ($products->count() > 0)
                    <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-3 xl:grid-cols-4" style="column-gap: 16px; row-gap: 28px;">
                        @foreach ($products as $product)
                            @include('components._product-card', ['product' => $product])
                        @endforeach
                    </div>

                    @if ($products->hasPages())
                        <div class="mt-8 rounded-2xl border border-[#EBE1CF] bg-white p-3.5 shadow-xs">
                            {{ $products->onEachSide(1)->links('components.pagination') }}
                        </div>
                    @endif
                @else
                    <div class="rounded-2xl border-2 border-dashed border-[#E6D7B8] bg-white px-6 py-16 text-center">
                        <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-full bg-[#FAF5EA] text-[#8C6314]">
                            <svg class="h-6 w-6 text-[#8C6314]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="11" cy="11" r="8"/>
                                <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                            </svg>
                        </div>
                        <h2 class="font-sans text-base font-bold text-[#181512]">কোনো মিল পাওয়া যায়নি</h2>
                        <p class="mt-1 text-xs text-[#8C7E6D]">অন্য কোনো শব্দ, লেখক বা বিষয় দিয়ে অনুসন্ধান করার চেষ্টা করুন।</p>
                        <a href="{{ route('categories.index') }}" class="mt-4 inline-flex rounded-full bg-[#181512] text-[#E8C96A] border border-[#C9A84C]/40 px-5 py-2 text-xs font-bold transition hover:bg-[#C9A84C] hover:text-[#12100E]" style="text-decoration: none;">
                            সকল ক্যাটাগরি দেখুন →
                        </a>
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
                    <a href="{{ route('search', ['q' => $search]) }}" class="bb-filter-reset">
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
                <form id="mobile-search-filter-form"
                      method="GET"
                      action="{{ route('search') }}"
                      class="flex flex-col gap-4">
                    <input type="hidden" name="sort" value="{{ $filters['sort'] ?? 'newest' }}" id="mobile-search-sort-value">
                    <input type="hidden" name="per_page" value="{{ request('per_page', 24) }}">

                    <!-- Keyword Search Field -->
                    <div class="bb-filter-group">
                        <label for="mobile-search-keyword" class="bb-filter-label">অনুসন্ধান কি-ওয়ার্ড</label>
                        <div class="bb-filter-input-wrap">
                            <input id="mobile-search-keyword"
                                   type="search"
                                   name="q"
                                   value="{{ $search }}"
                                   maxlength="120"
                                   placeholder="বইয়ের নাম, SKU, লেখক..."
                                   class="bb-filter-input-text">
                            <svg class="bb-filter-input-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </div>
                    </div>

                    <!-- Category Selector -->
                    @if (isset($categories) && count($categories) > 0)
                        <div class="bb-filter-group-bordered">
                            <label for="mobile-search-category" class="bb-filter-label">বিষয় ও ক্যাটাগরি</label>
                            <select id="mobile-search-category"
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
        </div>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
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
            const mobileSortControl = document.getElementById('mobile-search-sort-control');
            mobileSortControl?.addEventListener('change', function () {
                const url = new URL(window.location.href);
                url.searchParams.set('sort', mobileSortControl.value);
                url.searchParams.delete('page');
                window.location.href = url.toString();
            });
        });
    </script>
</x-layouts.app>

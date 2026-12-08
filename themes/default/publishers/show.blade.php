<x-layouts.app :publisher="$publisher">
    <main class="mx-auto w-full max-w-[1250px] flex-1 space-y-6 px-4 py-8 sm:px-6 md:px-12">
        <!-- Breadcrumb Navigation -->
        <nav class="bb-product-breadcrumb" aria-label="Breadcrumb" style="margin-bottom: 0;">
            <a href="{{ route('index') }}">হোম</a>
            <span aria-hidden="true">&gt;</span>
            <a href="{{ route('publishers.index') }}">প্রকাশনীসমূহ</a>
            <span aria-hidden="true">&gt;</span>
            <span style="font-weight: 700; color: #181512;" aria-current="page">{{ $publisher->name }}</span>
        </nav>

        <!-- Publisher Info Card -->
        <section class="bb-publisher-hero relative overflow-hidden rounded-2xl border border-[#E8DFD0] bg-white p-6 shadow-xs md:p-8">
            <div class="flex flex-col sm:flex-row items-center sm:items-start gap-6">
                <!-- Avatar / Logo Frame -->
                <div class="flex h-24 w-24 sm:h-28 sm:w-28 flex-shrink-0 items-center justify-center overflow-hidden rounded-2xl border-2 border-[#E5D7BE] bg-white p-2 shadow-xs">
                    @if ($publisher->photo_url)
                        <img src="{{ $publisher->photo_url }}" alt="{{ $publisher->name }}" class="h-full w-full object-contain rounded-xl">
                    @else
                        <svg class="h-10 w-10 text-[#C9A84C]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M3 21h18"/>
                            <path d="M5 21V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16"/>
                            <path d="M9 9h1"/>
                            <path d="M9 13h1"/>
                            <path d="M9 17h1"/>
                            <path d="M14 9h1"/>
                            <path d="M14 13h1"/>
                            <path d="M14 17h1"/>
                        </svg>
                    @endif
                </div>

                <!-- Info Suite -->
                <div class="flex-1 text-center sm:text-left min-w-0 w-full">
                    <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
                        <div class="space-y-1">
                            <!-- Badges -->
                            <div class="flex items-center gap-2 justify-center sm:justify-start flex-wrap">
                                <span class="inline-flex items-center gap-1.5 rounded-full border border-[#E5D5B8] bg-[#FAF5EA] px-3 py-0.5 text-xs font-bold text-[#8C6314]">
                                    <svg class="h-3.5 w-3.5 text-[#8C6314]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M3 21h18"/>
                                        <path d="M5 21V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16"/>
                                        <path d="M9 9h1"/>
                                        <path d="M9 13h1"/>
                                        <path d="M14 9h1"/>
                                        <path d="M14 13h1"/>
                                    </svg>
                                    <span>প্রকাশনী পরিচিতি</span>
                                </span>
                            </div>

                            <!-- Publisher Name -->
                            <h1 class="font-sans text-2xl sm:text-3xl font-bold text-[#181512] leading-tight pt-1 inline-flex items-center justify-center sm:justify-start gap-2 flex-wrap">
                                <span>{{ $publisher->name }}</span>
                                @if ($publisher->is_verified)
                                    <span title="ভেরিফাইড প্রকাশনী"
                                          aria-label="ভেরিফাইড প্রকাশনী"
                                          style="display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                            <path d="M12 2L14.8 4.1L18.3 3.7L19.4 7L22.5 8.8L21.8 12L22.5 15.2L19.4 17L18.3 20.3L14.8 19.9L12 22L9.2 19.9L5.7 20.3L4.6 17L1.5 15.2L2.2 12L1.5 8.8L4.6 7L5.7 3.7L9.2 4.1L12 2Z" fill="#1D9BF0"/>
                                            <path d="M8.5 12.2L10.8 14.5L15.6 9.6" stroke="#FFFFFF" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </span>
                                @endif
                            </h1>

                            <!-- Optional Meta (Address / Website) - NO EMAIL -->
                            @if ($publisher->address || $publisher->website)
                                <div class="flex items-center gap-3 pt-1 flex-wrap justify-center sm:justify-start text-xs text-[#786C5E] font-medium">
                                    @if ($publisher->address)
                                        <span class="inline-flex items-center gap-1">
                                            <i class="fas fa-map-marker-alt text-[#C9A84C]"></i>
                                            <span>{{ $publisher->address }}</span>
                                        </span>
                                    @endif
                                    @if ($publisher->website)
                                        <a href="{{ $publisher->website }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 hover:text-[#9A7318] transition text-[#786C5E]" style="text-decoration: none;">
                                            <i class="fas fa-globe text-[#C9A84C]"></i>
                                            <span>{{ parse_url($publisher->website, PHP_URL_HOST) ?: $publisher->website }}</span>
                                        </a>
                                    @endif
                                </div>
                            @endif

                            @php
                                $isFollowingPub = auth('customer')->check() ? auth('customer')->user()->isFollowing($publisher) : false;
                            @endphp
                            <!-- Action Row -->
                            <div class="flex items-center gap-3 pt-3 flex-wrap justify-center sm:justify-start">
                                <button type="button" 
                                        id="pub-follow-btn" 
                                        onclick="togglePubFollow('{{ route('follow.publisher', $publisher->id) }}')" 
                                        style="{{ $isFollowingPub ? 'background: #181512; color: #FAF5EA; border: 1.5px solid #C9A84C;' : 'background: linear-gradient(135deg, #D4AF37, #C29B27); color: #181512; border: 1.5px solid #C9A84C;' }} font-family: 'Hind Siliguri', sans-serif; font-size: 13px; font-weight: 700; padding: 6px 18px; border-radius: 9999px; cursor: pointer; transition: all 0.2s ease; display: inline-flex; align-items: center; gap: 6px; box-shadow: 0 3px 10px rgba(201, 168, 76, 0.25);">
                                    <i id="pub-follow-icon" class="fas {{ $isFollowingPub ? 'fa-check' : 'fa-plus' }}"></i>
                                    <span id="pub-follow-text">{{ $isFollowingPub ? 'অনুসরণ করছেন' : 'অনুসরণ করুন' }}</span>
                                </button>
                                <span class="inline-flex items-center gap-1.5 rounded-full border border-[#EBE1CF] bg-[#F8F5EE] px-3.5 py-1 text-xs font-semibold text-[#786C5E]">
                                    <i class="fas fa-users text-[#C9A84C]"></i>
                                    <span><strong id="pub-followers-count" class="text-[#181512] font-bold">{{ number_format($publisher->followersCount()) }}</strong> জন অনুসারী</span>
                                </span>
                            </div>
                        </div>

                        <!-- Published Books Stat Card -->
                        <div class="flex flex-col items-center justify-center rounded-2xl border border-[#E5D7BE] bg-[#FAF7F0] px-5 py-3 text-center min-w-[130px] flex-shrink-0 shadow-2xs self-center sm:self-start">
                            <span class="text-xs font-semibold text-[#8C6314]">মোট প্রকাশিত বই</span>
                            <span class="font-sans text-2xl font-black text-[#181512] mt-0.5">{{ number_format($products->total()) }}</span>
                        </div>
                    </div>

                    <!-- Description with divider -->
                    <div class="mt-5 pt-4 border-t border-[#F2ECE1]">
                        <div class="bb-readmore-wrapper">
                            <div class="bb-readmore-content" data-clamp-height="110" style="font-family: 'Hind Siliguri', sans-serif; font-size: 14.5px; color: #4A4033; line-height: 1.8;">
                                {{ $publisher->description_bn ?: $publisher->description ?: ($publisher->name . '-এর প্রকাশিত সকল মৌলিক, অনুবাদ ও সংকলন বইসমূহ নিচে তালিকাভুক্ত করা হয়েছে। আপনার পছন্দের বইটি সহজে সংগ্রহ করুন।') }}
                                <div class="bb-readmore-fade"></div>
                            </div>
                            <button type="button" class="bb-readmore-btn" aria-expanded="false">
                                <span>আরও দেখুন</span>
                                <svg class="bb-readmore-chevron" width="12" height="12" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Books Section with Sidebar Filter -->
        <section class="space-y-5" style="margin-top: 36px;">
            <div class="bb-section-header">
                <div>
                    <h2 class="bb-section-title">
                        {{ $publisher->name }}-এর প্রকাশিত বইসমূহ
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
                            <a href="{{ route('publishers.show', $publisher->id) }}" class="bb-filter-reset">
                                রিসেট
                            </a>
                        </div>

                        <form id="publisher-filter-form"
                              method="GET"
                              action="{{ route('publishers.show', $publisher->id) }}">
                            <input type="hidden" name="sort" value="{{ $filters['sort'] ?? 'best_selling' }}" id="publisher-sort-value">
                            <input type="hidden" name="per_page" value="{{ request('per_page', 24) }}">

                            <!-- Search Field -->
                            <div class="bb-filter-group">
                                <label for="publisher-book-search" class="bb-filter-label">বইয়ের নাম দিয়ে খুঁজুন</label>
                                <div class="bb-filter-input-wrap">
                                    <input id="publisher-book-search"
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
                                    <label for="publisher-author" class="bb-filter-label">লেখক</label>
                                    <select id="publisher-author"
                                            name="author"
                                            class="bb-filter-select">
                                        <option value="">সকল লেখক</option>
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
                                    <label for="publisher-category" class="bb-filter-label">বিষয় ও ক্যাটাগরি</label>
                                    <select id="publisher-category"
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

                <!-- Books Grid & Toolbar -->
                <section class="space-y-5 lg:col-span-9" aria-label="Books">
                    @include('components._catalog-combos-showcase', [
                        'combos' => $featuredCombos ?? collect(),
                        'title' => $publisher->name . '-এর বিশেষ কম্বো ও বক্সসেট প্যাকেজ',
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
                                $activePublisherFilterCount = 0;
                                if (filled(request('search'))) $activePublisherFilterCount++;
                                if (filled(request('category'))) $activePublisherFilterCount++;
                                if (filled(request('author'))) $activePublisherFilterCount++;
                                if (filled(request('min_price'))) $activePublisherFilterCount++;
                                if (filled(request('max_price'))) $activePublisherFilterCount++;
                                if (request('stock') === 'in_stock') $activePublisherFilterCount++;
                            @endphp
                            @if ($activePublisherFilterCount > 0)
                                <span class="bb-filter-count-badge">{{ $activePublisherFilterCount }}</span>
                            @endif
                        </button>

                        <div class="bb-catalog-mobile-sort-wrap">
                            <select id="mobile-publisher-sort-control" class="bb-catalog-mobile-sort-select" aria-label="বই সাজান">
                                <option value="best_selling" @selected(($filters['sort'] ?? 'best_selling') === 'best_selling')>সর্বোচ্চ বিক্রিত</option>
                                <option value="newest" @selected(($filters['sort'] ?? '') === 'newest')>নতুন প্রকাশিত</option>
                                <option value="rating_desc" @selected(($filters['sort'] ?? '') === 'rating_desc')>সর্বোচ্চ রেটিং ও রিভিউ</option>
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
                                <label for="publisher-catalog-sort" class="bb-catalog-label">সাজান:</label>
                                <select id="publisher-catalog-sort"
                                        class="bb-catalog-select"
                                        onchange="document.getElementById('publisher-sort-value').value=this.value; document.getElementById('publisher-filter-form').submit();">
                                    <option value="best_selling" @selected(($filters['sort'] ?? 'best_selling') === 'best_selling')>সর্বোচ্চ বিক্রিত</option>
                                    <option value="newest" @selected(($filters['sort'] ?? '') === 'newest')>নতুন প্রকাশিত</option>
                                <option value="rating_desc" @selected(($filters['sort'] ?? '') === 'rating_desc')>সর্বোচ্চ রেটিং ও রিভিউ</option>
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
                            <p class="mt-1 text-xs text-[#8C7E6D]">অন্য কোনো লেখক, বিষয় বা মূল্য ফিল্টার দিয়ে চেষ্টা করুন।</p>
                            <a href="{{ route('publishers.show', $publisher->id) }}"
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
                    <a href="{{ route('publishers.show', $publisher->id) }}" class="bb-filter-reset">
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
                <form id="mobile-publisher-filter-form" method="GET" action="{{ route('publishers.show', $publisher->id) }}" class="flex flex-col gap-4">
                    <input type="hidden" name="sort" value="{{ $filters['sort'] ?? 'best_selling' }}" id="mobile-publisher-filter-sort-value">
                    <input type="hidden" name="per_page" value="{{ request('per_page', 24) }}">

                    <!-- Search Field -->
                    <div class="bb-filter-group">
                        <label for="mobile-publisher-book-search" class="bb-filter-label">বইয়ের নাম দিয়ে খুঁজুন</label>
                        <div class="bb-filter-input-wrap">
                            <input id="mobile-publisher-book-search"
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
                            <label for="mobile-publisher-author" class="bb-filter-label">লেখক</label>
                            <select id="mobile-publisher-author" name="author" class="bb-filter-select">
                                <option value="">সকল লেখক</option>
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
                            <label for="mobile-publisher-category" class="bb-filter-label">বিষয় ও ক্যাটাগরি</label>
                            <select id="mobile-publisher-category" name="category" class="bb-filter-select">
                                <option value="">সকল বিষয় ও ক্যাটাগরি</option>
                                @foreach ($categories as $cat)
                                    <option value="{{ $cat->slug }}" @selected(($filters['category'] ?? '') === $cat->slug)>
                                        {{ $cat->name }}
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
                        <label for="mobile-publisher-stock-checkbox" class="bb-filter-checkbox-text">
                            শুধুমাত্র স্টকে থাকা বই
                        </label>
                        <input type="checkbox" id="mobile-publisher-stock-checkbox" name="stock" value="in_stock"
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
        const mobileSortControl = document.getElementById('mobile-publisher-sort-control');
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
    function togglePubFollow(url) {
        const btn = document.getElementById('pub-follow-btn');
        const icon = document.getElementById('pub-follow-icon');
        const text = document.getElementById('pub-follow-text');
        const countEl = document.getElementById('pub-followers-count');
        
        btn.style.opacity = '0.6';
        btn.disabled = true;

        fetch(url, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            }
        })
        .then(async res => {
            if (res.status === 401) {
                const data = await res.json();
                window.location.href = data.login_url || '{{ route('customer.login') }}';
                return;
            }
            return res.json();
        })
        .then(data => {
            if (!data) return;
            if (data.status === 'success') {
                if (data.following) {
                    btn.style.background = '#181512';
                    btn.style.color = '#FAF5EA';
                    btn.style.border = '1.5px solid #C9A84C';
                    icon.className = 'fas fa-check';
                    text.textContent = 'অনুসরণ করছেন';
                } else {
                    btn.style.background = 'linear-gradient(135deg, #C9A84C, #A37C2C)';
                    btn.style.color = '#181512';
                    btn.style.border = '1.5px solid #C9A84C';
                    icon.className = 'fas fa-plus';
                    text.textContent = 'অনুসরণ করুন';
                }
                if (countEl) {
                    countEl.textContent = Number(data.followers_count).toLocaleString();
                }
            }
        })
        .catch(err => console.error(err))
        .finally(() => {
            btn.style.opacity = '1';
            btn.disabled = false;
        });
    }
    </script>
</x-layouts.app>

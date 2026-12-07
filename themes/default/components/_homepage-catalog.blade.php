        @php
            $firstSlider = $sliders[0] ?? null;
        @endphp

        @if ($firstSlider)
            <!-- SECTION 1: Ultra-Premium Responsive Smart-Hybrid Hero Slider -->
            <section class="relative px-4 pt-4 sm:px-6 md:px-12 md:pt-6">
                <div id="hero-slider"
                    tabindex="0"
                    aria-roledescription="carousel"
                    aria-label="Hero Highlights"
                    class="group relative mx-auto w-full max-w-[1250px] overflow-hidden rounded-2xl md:rounded-3xl border border-gold/40 shadow-xl bg-[#12100E] select-none focus:outline-none focus:ring-2 focus:ring-gold/60">

                    @php
                        $hasInitialText = filled($firstSlider['title'] ?? null) || filled($firstSlider['subtitle'] ?? null);
                    @endphp

                    <!-- Main Clickable Slide Link -->
                    <a id="slider-main-link"
                       href="{{ $firstSlider['button_url'] ?: '#' }}"
                       @if ($firstSlider['open_in_new_tab']) target="_blank" rel="noopener noreferrer" @endif
                       class="absolute inset-0 z-10 {{ empty($firstSlider['button_url']) ? 'pointer-events-none' : '' }}"
                       aria-label="{{ $firstSlider['title'] ?: ($firstSlider['badge'] ?: 'Banner Link') }}">
                    </a>

                    <!-- Slide Image (In-flow block element gives container its natural responsive height!) -->
                    <img id="slider-bg"
                        src="{{ $firstSlider['image_url'] }}"
                        srcset="{{ $firstSlider['image_mobile_url'] ?? $firstSlider['image_url'] }} 600w, {{ $firstSlider['image_url'] }} 1250w"
                        sizes="(max-width: 640px) 100vw, 1250px"
                        alt="{{ $firstSlider['image_alt'] ?? ($firstSlider['title'] ?? 'Hero Banner') }}"
                        fetchpriority="high"
                        loading="eager"
                        decoding="async"
                        style="width: 100%; height: auto; display: block;"
                        class="w-full h-auto block transition-opacity duration-300 ease-in-out {{ $hasInitialText ? 'brightness-[0.45]' : 'brightness-100' }}">

                    <!-- Overlay Gradient (Active only when slide has text/title) -->
                    <div id="slider-overlay"
                        class="absolute inset-0 z-10 pointer-events-none bg-gradient-to-r from-black/85 via-black/55 to-transparent transition-opacity duration-500 {{ $hasInitialText ? 'opacity-100' : 'opacity-0' }}">
                    </div>

                    <!-- Slide Text Content Box (Active only when slide has title/subtitle/button) -->
                    <div id="slider-content-wrap"
                        class="absolute inset-y-0 left-0 z-20 flex flex-col justify-center max-w-[85%] sm:max-w-xl md:max-w-2xl space-y-1 sm:space-y-2 md:space-y-2.5 py-2 sm:py-6 md:py-8 pl-4 sm:pl-16 md:pl-24 pr-4 transition-opacity duration-500 pointer-events-none {{ ($hasInitialText || filled($firstSlider['button_text'] ?? null)) ? 'opacity-100' : 'opacity-0' }}">
                        
                        <span id="slider-badge"
                            class="inline-block self-start rounded-full bg-gradient-to-r from-gold to-[#E8C96A] px-2 py-0.5 sm:px-3 sm:py-1 text-[8px] sm:text-[10px] font-extrabold uppercase tracking-widest text-[#12100E] shadow-md {{ filled($firstSlider['badge'] ?? null) ? '' : 'hidden' }}">
                            {{ $firstSlider['badge'] ?? '' }}
                        </span>

                        <h1 id="slider-title"
                            class="font-display text-sm sm:text-xl md:text-2xl lg:text-3xl font-bold leading-tight sm:leading-snug text-white drop-shadow-md line-clamp-2 {{ filled($firstSlider['title'] ?? null) ? '' : 'hidden' }}">
                            {{ $firstSlider['title'] ?? '' }}
                        </h1>

                        <p id="slider-subtitle"
                            class="max-w-md md:max-w-lg text-xs sm:text-sm leading-relaxed text-white/90 drop-shadow-sm line-clamp-2 sm:line-clamp-3 {{ filled($firstSlider['subtitle'] ?? null) ? 'hidden sm:block' : 'hidden' }}">
                            {{ $firstSlider['subtitle'] ?? '' }}
                        </p>

                        <div id="slider-btn-wrap"
                            class="pt-0.5 sm:pt-1.5 pointer-events-auto {{ (filled($firstSlider['button_text'] ?? null) && filled($firstSlider['button_url'] ?? null)) ? '' : 'hidden' }}">
                            <a id="slider-link"
                                href="{{ $firstSlider['button_url'] ?: '#' }}"
                                @if ($firstSlider['open_in_new_tab']) target="_blank" rel="noopener noreferrer" @endif
                                class="relative z-10 inline-flex items-center space-x-1.5 sm:space-x-2 rounded-lg sm:rounded-xl bg-gradient-to-r from-gold to-[#E8C96A] px-2.5 py-1 sm:px-4 sm:py-2 text-[10px] sm:text-xs font-extrabold uppercase tracking-wider text-[#12100E] shadow-xl transition hover:brightness-110 active:scale-95">
                                <span id="slider-button-text">
                                    {{ $firstSlider['button_text'] ?? '' }}
                                </span>
                                <span aria-hidden="true">→</span>
                            </a>
                        </div>
                    </div>

                    <!-- Previous Button (Circular White / Gold Border Button - Tablet & Desktop only) -->
                    <button id="slider-prev" type="button" aria-label="Previous slide"
                        style="background: rgba(255, 255, 255, 0.96); box-shadow: 0 4px 15px rgba(0, 0, 0, 0.18); border: 1.5px solid rgba(212, 163, 62, 0.45); color: #1f2937;"
                        class="absolute left-2 sm:left-4 top-1/2 z-10 hidden sm:flex h-9 w-9 sm:h-11 sm:w-11 -translate-y-1/2 items-center justify-center rounded-full transition-all duration-200 hover:scale-105 active:scale-95 cursor-pointer pointer-events-auto opacity-85 hover:opacity-100 group-hover:opacity-100">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7" />
                        </svg>
                    </button>

                    <!-- Next Button (Circular White / Gold Border Button - Tablet & Desktop only) -->
                    <button id="slider-next" type="button" aria-label="Next slide"
                        style="background: rgba(255, 255, 255, 0.96); box-shadow: 0 4px 15px rgba(0, 0, 0, 0.18); border: 1.5px solid rgba(212, 163, 62, 0.45); color: #1f2937;"
                        class="absolute right-2 sm:right-4 top-1/2 z-10 hidden sm:flex h-9 w-9 sm:h-11 sm:w-11 -translate-y-1/2 items-center justify-center rounded-full transition-all duration-200 hover:scale-105 active:scale-95 cursor-pointer pointer-events-auto opacity-85 hover:opacity-100 group-hover:opacity-100">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
                        </svg>
                    </button>

                    <!-- Minimal Dots Indicator -->
                    <div id="slider-dots"
                        class="absolute bottom-3 sm:bottom-4 left-1/2 z-10 flex -translate-x-1/2 items-center space-x-1.5 sm:space-x-2 rounded-full bg-black/40 px-3 py-1.5 backdrop-blur-xs border border-white/10 pointer-events-auto">
                    </div>
                </div>
            </section>

            <script>
                document.addEventListener('DOMContentLoaded', () => {
                    const sliderEl = document.getElementById('hero-slider');
                    const slides = @json($sliders);

                    if (!sliderEl || !slides.length) {
                        return;
                    }

                    const elements = {
                        background: document.getElementById('slider-bg'),
                        overlay: document.getElementById('slider-overlay'),
                        contentWrap: document.getElementById('slider-content-wrap'),
                        badge: document.getElementById('slider-badge'),
                        title: document.getElementById('slider-title'),
                        subtitle: document.getElementById('slider-subtitle'),
                        btnWrap: document.getElementById('slider-btn-wrap'),
                        link: document.getElementById('slider-link'),
                        buttonText: document.getElementById('slider-button-text'),
                        mainLink: document.getElementById('slider-main-link'),
                        dots: document.getElementById('slider-dots'),
                        previousButton: document.getElementById('slider-prev'),
                        nextButton: document.getElementById('slider-next'),
                    };

                    let currentSlide = 0;
                    let autoplayTimer = null;

                    // Preload all slider images in background for instant transition
                    slides.forEach(slide => {
                        if (slide && slide.image_url) {
                            const img = new Image();
                            img.src = slide.image_url;
                        }
                        if (slide && slide.image_mobile_url && slide.image_mobile_url !== slide.image_url) {
                            const mobileImg = new Image();
                            mobileImg.src = slide.image_mobile_url;
                        }
                    });

                    const renderDots = () => {
                        if (!elements.dots) return;
                        elements.dots.innerHTML = '';

                        slides.forEach((slide, index) => {
                            const dot = document.createElement('button');
                            dot.type = 'button';
                            dot.setAttribute('aria-label', `Go to slide ${index + 1}`);

                            dot.className = [
                                'rounded-full transition-all duration-300 cursor-pointer',
                                index === currentSlide ?
                                'w-6 h-2 bg-gradient-to-r from-gold to-[#E8C96A] shadow-sm' :
                                'w-2 h-2 bg-white/50 hover:bg-white/90'
                            ].join(' ');

                            dot.addEventListener('click', (e) => {
                                e.stopPropagation();
                                currentSlide = index;
                                renderSlide();
                                restartAutoplay();
                            });

                            elements.dots.appendChild(dot);
                        });
                    };

                    const renderSlide = () => {
                        const slide = slides[currentSlide];
                        if (!slide) return;

                        if (elements.background) elements.background.classList.add('opacity-0');

                        setTimeout(() => {
                            const hasText = Boolean(slide.title && String(slide.title).trim()) || Boolean(slide.subtitle && String(slide.subtitle).trim());
                            const hasButton = Boolean(slide.button_text && String(slide.button_text).trim() && slide.button_url);

                            if (elements.background) {
                                const mobileUrl = slide.image_mobile_url || slide.image_url;
                                elements.background.srcset = `${mobileUrl} 600w, ${slide.image_url} 1250w`;
                                elements.background.src = slide.image_url;
                                elements.background.alt = slide.image_alt || slide.title || 'Hero Banner';

                                if (hasText) {
                                    elements.background.classList.add('brightness-[0.45]');
                                    elements.background.classList.remove('brightness-100');
                                } else {
                                    elements.background.classList.remove('brightness-[0.45]');
                                    elements.background.classList.add('brightness-100');
                                }
                                elements.background.classList.remove('opacity-0');
                            }

                            if (elements.overlay) {
                                if (hasText) {
                                    elements.overlay.classList.remove('opacity-0');
                                    elements.overlay.classList.add('opacity-100');
                                } else {
                                    elements.overlay.classList.add('opacity-0');
                                    elements.overlay.classList.remove('opacity-100');
                                }
                            }

                            if (elements.contentWrap) {
                                if (hasText || hasButton) {
                                    elements.contentWrap.classList.remove('opacity-0');
                                    elements.contentWrap.classList.add('opacity-100');
                                } else {
                                    elements.contentWrap.classList.add('opacity-0');
                                    elements.contentWrap.classList.remove('opacity-100');
                                }
                            }

                            if (elements.badge) {
                                if (slide.badge && String(slide.badge).trim()) {
                                    elements.badge.textContent = String(slide.badge).trim();
                                    elements.badge.className = 'inline-block self-start rounded-full bg-gradient-to-r from-gold to-[#E8C96A] px-2 py-0.5 sm:px-3 sm:py-1 text-[8px] sm:text-[10px] font-extrabold uppercase tracking-widest text-[#12100E] shadow-md';
                                } else {
                                    elements.badge.textContent = '';
                                    elements.badge.className = 'hidden';
                                }
                            }

                            if (elements.title) {
                                if (slide.title && String(slide.title).trim()) {
                                    elements.title.textContent = String(slide.title).trim();
                                    elements.title.className = 'font-display text-sm sm:text-xl md:text-2xl lg:text-3xl font-bold leading-tight sm:leading-snug text-white drop-shadow-md line-clamp-2';
                                } else {
                                    elements.title.textContent = '';
                                    elements.title.className = 'hidden';
                                }
                            }

                            if (elements.subtitle) {
                                if (slide.subtitle && String(slide.subtitle).trim()) {
                                    elements.subtitle.textContent = String(slide.subtitle).trim();
                                    elements.subtitle.className = 'max-w-md md:max-w-lg text-xs sm:text-sm leading-relaxed text-white/90 drop-shadow-sm line-clamp-2 sm:line-clamp-3 hidden sm:block';
                                } else {
                                    elements.subtitle.textContent = '';
                                    elements.subtitle.className = 'hidden';
                                }
                            }

                            if (elements.btnWrap && elements.link && elements.buttonText) {
                                if (hasButton) {
                                    elements.buttonText.textContent = String(slide.button_text).trim();
                                    elements.link.href = slide.button_url;
                                    if (slide.open_in_new_tab) {
                                        elements.link.target = '_blank';
                                        elements.link.rel = 'noopener noreferrer';
                                    } else {
                                        elements.link.removeAttribute('target');
                                        elements.link.removeAttribute('rel');
                                    }
                                    elements.btnWrap.classList.remove('hidden');
                                } else {
                                    elements.btnWrap.classList.add('hidden');
                                }
                            }

                            if (elements.mainLink) {
                                if (slide.button_url) {
                                    elements.mainLink.href = slide.button_url;
                                    elements.mainLink.classList.remove('pointer-events-none');
                                    if (slide.open_in_new_tab) {
                                        elements.mainLink.target = '_blank';
                                        elements.mainLink.rel = 'noopener noreferrer';
                                    } else {
                                        elements.mainLink.removeAttribute('target');
                                        elements.mainLink.removeAttribute('rel');
                                    }
                                } else {
                                    elements.mainLink.href = '#';
                                    elements.mainLink.classList.add('pointer-events-none');
                                }
                            }

                            renderDots();
                        }, 140);
                    };

                    const nextSlide = () => {
                        if (!slides || slides.length <= 1) return;
                        currentSlide = (currentSlide + 1) % slides.length;
                        renderSlide();
                    };

                    const previousSlide = () => {
                        if (!slides || slides.length <= 1) return;
                        currentSlide = (currentSlide - 1 + slides.length) % slides.length;
                        renderSlide();
                    };

                    const startAutoplay = () => {
                        if (!slides || slides.length <= 1) return;
                        autoplayTimer = setInterval(nextSlide, 5500);
                    };

                    const restartAutoplay = () => {
                        clearInterval(autoplayTimer);
                        startAutoplay();
                    };

                    if (elements.nextButton) {
                        elements.nextButton.addEventListener('click', (e) => {
                            e.preventDefault();
                            e.stopPropagation();
                            nextSlide();
                            restartAutoplay();
                        });
                    }

                    if (elements.previousButton) {
                        elements.previousButton.addEventListener('click', (e) => {
                            e.preventDefault();
                            e.stopPropagation();
                            previousSlide();
                            restartAutoplay();
                        });
                    }

                    if (slides.length <= 1) {
                        if (elements.previousButton) elements.previousButton.classList.add('hidden');
                        if (elements.nextButton) elements.nextButton.classList.add('hidden');
                    }

                    // Pause autoplay on mouse hover, resume on mouse leave
                    sliderEl.addEventListener('mouseenter', () => clearInterval(autoplayTimer));
                    sliderEl.addEventListener('mouseleave', () => startAutoplay());

                    // Keyboard navigation
                    sliderEl.addEventListener('keydown', (e) => {
                        if (e.key === 'ArrowRight') {
                            nextSlide();
                            restartAutoplay();
                        } else if (e.key === 'ArrowLeft') {
                            previousSlide();
                            restartAutoplay();
                        }
                    });

                    // Mobile Touch Swipe Navigation
                    let touchStartX = 0;
                    let touchEndX = 0;

                    sliderEl.addEventListener('touchstart', (e) => {
                        touchStartX = e.changedTouches[0].screenX;
                    }, { passive: true });

                    sliderEl.addEventListener('touchend', (e) => {
                        touchEndX = e.changedTouches[0].screenX;
                        const diff = touchStartX - touchEndX;
                        if (Math.abs(diff) > 45) {
                            if (diff > 0) {
                                nextSlide(); // Swipe left to next
                            } else {
                                previousSlide(); // Swipe right to prev
                            }
                            restartAutoplay();
                        }
                    }, { passive: true });

                    renderDots();
                    startAutoplay();
                });
            </script>
        @endif

        <!-- SECTION 2: Subject Categories -->
        <section class="px-6 md:px-12">
            <div class="mx-auto max-w-[1250px] space-y-5">
                <div class="bb-section-header">
                    <h2 class="bb-section-title">
                        বইয়ের বিষয় ও ক্যাটাগরি
                    </h2>

                    <a href="{{ route('categories.index') }}" class="bb-view-all-btn" aria-label="সব দেখুন — সকল বইয়ের বিষয় ও ক্যাটাগরি">
                        <span>সব দেখুন</span>
                        <span aria-hidden="true">→</span>
                    </a>
                </div>

                <div class="grid grid-cols-2 gap-3.5 text-center sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 sm:gap-4">
                    @forelse ($categories as $category)
                        @php
                            if (is_string($category)) {
                                continue;
                            }
                            $cSlug = is_array($category) ? ($category['slug'] ?? '') : ($category->slug ?? '');
                            $cName = is_array($category) ? ($category['name'] ?? '') : ($category->name ?? '');
                            $cImg = is_array($category) ? ($category['image_url'] ?? '') : ($category->image_url ?? '');
                            $cChildren = is_array($category) ? ($category['children'] ?? []) : ($category->children ?? []);
                            $childCount = is_countable($cChildren) ? count($cChildren) : 0;
                            if (empty($cSlug)) {
                                continue;
                            }
                        @endphp
                        <a href="{{ route('categories.show', ['category' => $cSlug]) }}" class="bb-category-card group">
                            <div class="bb-category-icon-wrapper">
                                @include('components._category-icon', ['name' => $cName, 'imageUrl' => $cImg])
                            </div>

                            <h3 class="bb-category-name">
                                {{ $cName }}
                            </h3>

                            <span class="bb-category-badge">
                                {{ $childCount > 0 ? $childCount . 'টি উপ-বিষয়' : 'বই সংগ্রহ' }}
                            </span>
                        </a>
                    @empty
                        <div class="col-span-full rounded-2xl border border-dashed border-[#E6D7B8] bg-white px-6 py-10 text-center">
                            <p class="text-sm text-gray-500">
                                বর্তমানে কোনো ক্যাটাগরি পাওয়া যায়নি।
                            </p>
                        </div>
                    @endforelse
                </div>
            </div>
        </section>

        <!-- SECTION 4: নতুন প্রকাশিত বই (NEWLY PUBLISHED) -->
        <section class="px-6 md:px-12">
            <div class="max-w-[1250px] mx-auto space-y-6">
                <div class="bb-section-header">
                    <h2 class="bb-section-title">
                        নতুন প্রকাশিত বইসমূহ
                    </h2>

                    <a href="{{ route('products.index',['sort'=>'newest']) }}" class="bb-view-all-btn" aria-label="সব দেখুন — নতুন প্রকাশিত সকল বই">
                        <span>সব দেখুন</span>
                        <span aria-hidden="true">→</span>
                    </a>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6" style="column-gap: 16px; row-gap: 28px;">
                    @if (isset($newlyReleased) && is_iterable($newlyReleased))
                        @foreach ($newlyReleased as $product)
                            @include('components._product-card', ['product' => $product])
                        @endforeach
                    @endif
                </div>
            </div>
        </section>

        <!-- SECTION 5A: সেরা কম্বো ও বক্সসেট অফার -->
        @if (isset($featuredCombos) && is_iterable($featuredCombos) && count($featuredCombos) > 0)
            <section class="px-6 md:px-12">
                <div class="mx-auto max-w-[1250px] space-y-6">
                    <div class="bb-section-header">
                        <div>
                            <h2 class="bb-section-title inline-flex items-center gap-2">
                                <svg class="h-5 w-5 text-amber-600 inline-block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M8.5 14.5A2.5 2.5 0 0 0 11 12c0-1.38-.5-2-1-3-1.072-2.143-.224-4.054 2-6 .5 2.5 2 4.9 4 6.5 2 1.6 3 3.5 3 5.5a7 7 0 1 1-14 0c0-1.153.433-2.294 1-3a2.5 2.5 0 0 0 2.5 2.5z"/></svg>
                                <span>সেরা কম্বো ও বক্সসেট অফার</span>
                            </h2>
                            <p class="mt-1 text-xs text-gray-500">
                                একাধিক বইয়ের আকর্ষণীয় বান্ডেল সাশ্রয়ী মূল্যে এক ক্লিকে অর্ডার করুন
                            </p>
                        </div>

                        <a href="{{ route('offers.index', ['kind' => 'combo']) }}" class="bb-view-all-btn" aria-label="সব কম্বো দেখুন — সেরা কম্বো ও বক্সসেট অফার">
                            <span>সব কম্বো দেখুন</span>
                            <span aria-hidden="true">→</span>
                        </a>
                    </div>

                    <div class="bb-combos-grid">
                        @foreach ($featuredCombos as $offerData)
                            @include('offers.partials.card', ['offerData' => $offerData])
                        @endforeach
                    </div>
                </div>
            </section>
        @endif


        <!-- SECTION 5B: বিশেষ ছাড় ও প্রকাশনী ক্যাম্পেইন -->
        @if (isset($featuredCampaigns) && is_iterable($featuredCampaigns) && count($featuredCampaigns) > 0)
            <section class="px-6 md:px-12">
                <div class="mx-auto max-w-[1250px] space-y-6">
                    <div class="bb-section-header">
                        <div>
                            <h2 class="bb-section-title inline-flex items-center gap-2">
                                <svg class="h-5 w-5 text-amber-600 inline-block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><circle cx="7" cy="7" r="1.5" fill="currentColor"/></svg>
                                <span>বিশেষ ছাড় ও প্রকাশনী ক্যাম্পেইন</span>
                            </h2>
                            <p class="mt-1 text-xs text-gray-500">
                                নির্দিষ্ট প্রকাশনী ও বিষয়ের বইয়ের ওপর চলমান আকর্ষণীয় মূল্যছাড়
                            </p>
                        </div>

                        <a href="{{ route('offers.index') }}" class="bb-view-all-btn" aria-label="সকল ক্যাম্পেইন দেখুন — বিশেষ ছাড় ও প্রকাশনী ক্যাম্পেইন">
                            <span>সকল ক্যাম্পেইন দেখুন</span>
                            <span aria-hidden="true">→</span>
                        </a>
                    </div>

                    <div class="bb-combos-grid">
                        @foreach ($featuredCampaigns as $offerData)
                            @include('offers.partials.card', ['offerData' => $offerData])
                        @endforeach
                    </div>
                </div>
            </section>
        @elseif (!isset($featuredCombos) || !is_iterable($featuredCombos) || count($featuredCombos) === 0)
            @if (isset($featuredOffers) && is_iterable($featuredOffers) && count($featuredOffers) > 0)
                <section class="px-6 md:px-12">
                    <div class="mx-auto max-w-[1250px] space-y-6">
                        <div class="bb-section-header">
                            <h2 class="bb-section-title">
                                বিশেষ ছাড় ও কম্বো অফার
                            </h2>

                            <a href="{{ route('offers.index') }}" class="bb-view-all-btn" aria-label="সবগুলো অফার দেখুন — বিশেষ ছাড় ও কম্বো অফার">
                                <span>সবগুলো অফার দেখুন</span>
                                <span aria-hidden="true">→</span>
                            </a>
                        </div>

                        <div class="bb-combos-grid">
                            @foreach ($featuredOffers as $offerData)
                                @include('offers.partials.card', ['offerData' => $offerData])
                            @endforeach
                        </div>
                    </div>
                </section>
            @endif
        @endif

        <!-- SECTION 6: প্রি-অর্ডার -->
        <section class="px-6 md:px-12">
            <div class="max-w-[1250px] mx-auto bg-[#FAF5EA] border border-[#E6D7B8] rounded-3xl p-6 md:p-8 space-y-6 shadow-sm">
                <div class="bb-section-header" style="border-bottom-color: rgba(201, 168, 76, 0.3) !important;">
                    <h2 class="bb-section-title">
                        আসন্ন বইয়ের প্রি-অর্ডার
                    </h2>

                    <a href="{{ route('preorders.index') }}" class="bb-view-all-btn" aria-label="সকল প্রি-অর্ডার দেখুন — আসন্ন বইয়ের প্রি-অর্ডার">
                        <span>সকল প্রি-অর্ডার দেখুন</span>
                        <span aria-hidden="true">→</span>
                    </a>
                </div>

                @if (isset($preOrderProducts) && is_iterable($preOrderProducts) && count($preOrderProducts) > 0)
                    <div class="{{ count($preOrderProducts) > 1 ? 'grid grid-cols-1 gap-6 lg:grid-cols-2' : 'max-w-2xl mx-auto' }}">
                        @foreach ($preOrderProducts as $product)
                            @php
                                $preOrder = $product->preOrderConfiguration;
                                $remaining =
                                    $preOrder?->maximum_quantity === null
                                        ? null
                                        : max(0, $preOrder->maximum_quantity - $preOrder->allocated_quantity);
                                $author = $product->authors->first();
                                $category = $product->categories->first();
                            @endphp
                            <article class="bb-preorder-card group">
                                <!-- 3D Book Cover Wrap -->
                                <a href="{{ route('products.show', $product->slug) }}" class="bb-preorder-thumb-wrap">
                                    <span class="bb-preorder-badge inline-flex items-center gap-1">
                                        <svg class="h-3 w-3 text-white inline-block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
                                        <span>প্রি-অর্ডার</span>
                                    </span>
                                    <img src="{{ image_thumb($product->primaryImage?->path ?: ($product->primaryImage?->url ?: null), 320, 480, 88, 'webp') }}"
                                        alt="{{ $product->name }}"
                                        class="bb-preorder-img"
                                        loading="lazy"
                                        decoding="async"
                                        width="160"
                                        height="240"
                                        onerror="this.onerror=null;this.src='{{ asset('images/fallback-book.webp') }}';">
                                </a>

                                <!-- Content Area -->
                                <div class="bb-preorder-content">
                                    <!-- Badges: Release Date & Stock -->
                                    <div class="bb-preorder-meta-badges">
                                        <span class="bb-preorder-date-pill inline-flex items-center gap-1">
                                            <svg class="h-3 w-3 text-[#C9A84C]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                                            <span>প্রকাশ: {{ $preOrder?->expected_release_at?->format('d M Y') ?? 'ঘোষণা করা হবে' }}</span>
                                        </span>

                                        @if ($remaining !== null)
                                            <span class="bb-preorder-stock-pill inline-flex items-center gap-1">
                                                <svg class="h-3 w-3 text-amber-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M8.5 14.5A2.5 2.5 0 0 0 11 12c0-1.38-.5-2-1-3-1.072-2.143-.224-4.054 2-6 .5 2.5 2 4.9 4 6.5 2 1.6 3 3.5 3 5.5a7 7 0 1 1-14 0c0-1.153.433-2.294 1-3a2.5 2.5 0 0 0 2.5 2.5z"/></svg>
                                                <span>বাকি {{ number_format($remaining) }} কপি</span>
                                            </span>
                                        @endif
                                    </div>

                                    <!-- Title & Author -->
                                    <div class="my-auto py-1">
                                        <a href="{{ route('products.show', $product->slug) }}" style="text-decoration: none;">
                                            <h3 class="bb-preorder-title" title="{{ $product->name }}">
                                                {{ $product->name }}
                                            </h3>
                                        </a>

                                        <p class="bb-preorder-author">
                                            {{ $author ? ($author->name_bn ?: $author->name) : ($category ? $category->name : 'গ্রন্থবাজার প্রকাশনা') }}
                                        </p>
                                    </div>

                                    <!-- Pricing & Pre-order CTA -->
                                    <div class="bb-preorder-footer">
                                        <div class="bb-preorder-price-block">
                                            <span class="bb-preorder-price-label">প্রি-অর্ডার মূল্য</span>
                                            <div class="flex items-baseline gap-2">
                                                <span class="bb-preorder-price">৳ {{ number_format((float) $product->price, 0) }}</span>
                                                @if ($product->compare_at_price && $product->compare_at_price > $product->price)
                                                    <span class="bb-preorder-compare-price">৳ {{ number_format((float) $product->compare_at_price, 0) }}</span>
                                                @endif
                                            </div>
                                        </div>

                                        <a href="{{ route('products.show', $product->slug) }}" class="bb-preorder-btn inline-flex items-center justify-center gap-1">
                                            <svg class="h-3.5 w-3.5 text-current inline-block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
                                            <span>প্রি-অর্ডার করুন</span>
                                        </a>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @else
                    <div class="rounded-2xl border border-dashed border-[#E6D7B8] bg-white/70 px-6 py-8 text-center">
                        <p class="text-sm font-bold text-[#2C2213]">বর্তমানে কোনো সক্রিয় প্রি-অর্ডার নেই।</p>
                    </div>
                @endif
            </div>
        </section>

        <!-- SECTION 7: জনপ্রিয় লেখকগণ -->
        <section class="px-6 md:px-12" style="content-visibility: auto; contain-intrinsic-size: auto 500px;">
            <div class="max-w-[1250px] mx-auto space-y-6">
                <div class="bb-section-header">
                    <h2 class="bb-section-title">জনপ্রিয় লেখকগণ</h2>

                    <a href="{{ route('authors.index') }}" class="bb-view-all-btn" aria-label="সকল লেখক দেখুন — জনপ্রিয় লেখকগণ">
                        <span>সকল লেখক দেখুন</span>
                        <span aria-hidden="true">→</span>
                    </a>
                </div>

                @if (isset($popularAuthors) && is_iterable($popularAuthors) && count($popularAuthors) > 0)
                    <div class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
                        @foreach ($popularAuthors as $author)
                            <a href="{{ route('authors.show', ['author' => $author->slug]) }}"
                                class="bb-author-card group">
                                <div class="bb-author-avatar-wrap">
                                    @if ($author->photo_url)
                                        <img src="{{ image_thumb($author->photo ?: $author->photo_url, 120, 120, 75, 'webp') }}"
                                            alt="{{ $author->name_bn ?: $author->name }}"
                                            class="bb-author-avatar-img" loading="lazy" decoding="async" width="70" height="70">
                                    @else
                                        <span class="bb-author-initial">
                                            {{ mb_substr($author->name_bn ?: $author->name, 0, 1) }}
                                        </span>
                                    @endif
                                </div>

                                <h3 class="bb-author-name">
                                    {{ $author->name_bn ?: $author->name }}
                                </h3>

                                <span class="bb-author-badge">
                                    <svg class="h-3.5 w-3.5 text-[#8C6314]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
                                    <span>{{ number_format((int) $author->published_products_count) }} টি বই</span>
                                </span>

                                <span class="bb-author-cta">
                                    <span>বইসমূহ দেখুন</span>
                                    <span aria-hidden="true">→</span>
                                </span>
                            </a>
                        @endforeach
                    </div>
                @else
                    <div
                        class="rounded-2xl border border-dashed border-[#E6D7B8] bg-white px-6 py-8 text-center text-sm text-gray-500">
                        বর্তমানে জনপ্রিয় লেখকের তথ্য পাওয়া যাচ্ছে না।
                    </div>
                @endif
            </div>
        </section>

        <!-- SECTION 7B: জনপ্রিয় প্রকাশনীসমূহ -->
        @if (isset($popularPublishers) && is_iterable($popularPublishers) && count($popularPublishers) > 0)
            <section class="px-6 md:px-12" style="content-visibility: auto; contain-intrinsic-size: auto 500px;">
                <div class="max-w-[1250px] mx-auto space-y-6">
                    <div class="bb-section-header">
                        <h2 class="bb-section-title">জনপ্রিয় প্রকাশনীসমূহ</h2>

                        <a href="{{ route('publishers.index') }}" class="bb-view-all-btn" aria-label="সকল প্রকাশনী দেখুন — জনপ্রিয় প্রকাশনীসমূহ">
                            <span>সকল প্রকাশনী দেখুন</span>
                            <span aria-hidden="true">→</span>
                        </a>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
                        @foreach ($popularPublishers as $publisher)
                            <a href="{{ route('publishers.show', ['publisher' => $publisher->id]) }}"
                                class="bb-author-card group">
                                <div class="bb-author-avatar-wrap">
                                    @if ($publisher->photo_url)
                                        <img src="{{ image_thumb($publisher->photo ?: $publisher->photo_url, 120, 120, 85, 'webp') }}"
                                            alt="{{ $publisher->name }}"
                                            class="bb-author-avatar-img bb-publisher-avatar-img" loading="lazy" decoding="async" width="70" height="70">
                                    @else
                                        <span class="bb-author-initial" style="color: #9A7318;">
                                            <svg class="h-6 w-6 text-[#9A7318]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 21h18"/><path d="M5 21V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16"/><path d="M9 9h1"/><path d="M9 13h1"/><path d="M9 17h1"/><path d="M14 9h1"/><path d="M14 13h1"/><path d="M14 17h1"/></svg>
                                        </span>
                                    @endif
                                </div>

                                <h3 class="bb-author-name">
                                    {{ $publisher->name }}
                                </h3>

                                <span class="bb-author-badge">
                                    <svg class="h-3.5 w-3.5 text-[#8C6314]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
                                    <span>{{ number_format((int) ($publisher->published_products_count ?? $publisher->products()->published()->count())) }} টি বই</span>
                                </span>

                                <span class="bb-author-cta">
                                    <span>বইসমূহ দেখুন</span>
                                    <span aria-hidden="true">→</span>
                                </span>
                            </a>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif




        <!-- SECTION 8: বিষয়ভিত্তিক বেস্টসেলার ব্লক -->
        @if (isset($bestSellers) && is_iterable($bestSellers) && count($bestSellers) > 0)
            <section class="px-6 md:px-12" style="content-visibility: auto; contain-intrinsic-size: auto 500px;">
                <div class="max-w-[1250px] mx-auto space-y-6">
                    <div class="bb-section-header">
                        <h2 class="bb-section-title">বিষয়ভিত্তিক টপ র‌্যাঙ্কিং বইসমূহ</h2>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                        @foreach ($bestSellers as $category)
                            <div class="bg-white border border-[#EBE1CF] rounded-2xl p-5 space-y-4 shadow-sm hover:border-[#D4B258] transition-all">
                                <h3 class="font-sans font-bold text-sm text-[#181512] border-b border-[#F0E6D8] pb-2 min-h-[44px] flex items-center">
                                    {{ $category->name }}
                                </h3>

                                <div class="space-y-3">
                                    @foreach ($category->products as $index => $product)
                                        <a href="{{ route('products.show', $product->slug) }}"
                                            class="flex items-center space-x-3 group hover:bg-[#FAF5EA] p-2 rounded-xl transition-colors text-inherit no-underline">
                                            <span
                                                class="w-6 h-6 rounded-full bg-[#181512] text-[#E8C96A] font-mono font-bold text-[11px] flex items-center justify-center shrink-0">
                                                {{ $index + 1 }}
                                            </span>

                                            <img src="{{ image_thumb($product->primaryImage?->path ?: ($product->primaryImage?->url ?: null), 80, 106, 75, 'webp') }}"
                                                alt="{{ $product->name }}"
                                                class="w-9 h-12 object-cover rounded-md border border-[#EDE3D2] shrink-0" loading="lazy" decoding="async"
                                                width="36" height="48"
                                                onerror="this.onerror=null;this.src='{{ asset('images/fallback-book.webp') }}';">

                                            <div class="flex-1 min-w-0">
                                                <p class="font-sans font-bold text-xs text-[#181512] line-clamp-2 leading-snug group-hover:text-[#9A7318]">
                                                    {{ $product->name }}
                                                </p>
                                                <span class="font-mono text-xs font-bold text-[#8A6315]">
                                                    ৳ {{ number_format($product->price) }}
                                                </span>
                                            </div>
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        <!-- SECTION: লাইভ অর্ডার ট্র্যাকিং (Homepage Live Order Tracking) -->
        @include('components._homepage-order-tracking')



<x-layouts.app>
    @if (!empty($lcpBannerUrl))
        @push('head')
            <link rel="preload" as="image" href="{{ $lcpBannerUrl }}" imagesrcset="{{ $lcpMobileBannerUrl }} 600w, {{ $lcpBannerUrl }} 1250w" imagesizes="(max-width: 640px) 100vw, 1250px" fetchpriority="high">
        @endpush
    @endif

    <!-- Main Content -->
    <main class="flex-1 space-y-12 pb-16">

        {!! $catalogHtml ?? view('components._homepage-catalog')->render() !!}

        <!-- SECTION 9: সম্প্রতি দেখা বইসমূহ (Recently Viewed Books) -->
        @if (isset($recentlyViewed) && is_iterable($recentlyViewed) && count($recentlyViewed) > 0)
            <section class="px-6 md:px-12" id="recently-viewed-section" style="content-visibility: auto; contain-intrinsic-size: auto 500px;">
                <div class="max-w-[1250px] mx-auto space-y-6">
                    <div class="bb-section-header">
                        <h2 class="bb-section-title">
                            সম্প্রতি দেখা বইসমূহ
                        </h2>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6" style="column-gap: 16px; row-gap: 28px;">
                        @foreach ($recentlyViewed as $product)
                            @include('components._product-card', ['product' => $product])
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

    </main>
</x-layouts.app>

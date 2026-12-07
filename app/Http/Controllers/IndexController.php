<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Publisher;
use App\Services\Author\PopularAuthorService;
use App\Services\CategoryService;
use App\Services\Offer\StorefrontOfferService;
use App\Services\Product\ProductService;
use App\Services\Product\RecentlyViewedProductService;
use App\Services\PreOrder\PreOrderService;
use App\Services\SettingService;
use App\Services\SliderService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

final class IndexController extends Controller
{
    public function __construct(
        private readonly SliderService $sliderService,
        private readonly CategoryService $categoryService,
        private readonly ProductService $productService,
        private readonly StorefrontOfferService $offerService,
        private readonly PopularAuthorService $popularAuthorService,
        private readonly RecentlyViewedProductService $recentlyViewedProductService,
        private readonly PreOrderService $preOrderService,
        private readonly SettingService $settingService,
    ) {
    }

    public function __invoke(Request $request): View
    {
        $this->preOrderService->releaseExpiredThrottled();

        $version = (int) Cache::get('catalog:version', 29);
        $cacheKey = "storefront:homepage:catalog_html:v{$version}";

        $sliders = $this->sliderService->active();
        $firstSlider = $sliders[0] ?? null;
        $lcpBannerUrl = $firstSlider['image_url'] ?? null;
        $lcpMobileBannerUrl = $firstSlider['image_mobile_url'] ?? $lcpBannerUrl;

        $catalogHtml = Cache::remember($cacheKey, now()->addMinutes(30), function () use ($sliders): string {
            $featuredCats = collect($this->categoryService->featuredTree());
            $activeCats = collect($this->categoryService->activeTree());
            $homepageCategories = $featuredCats
                ->concat($activeCats->reject(static fn ($cat) => $featuredCats->contains('id', $cat['id'])))
                ->take(12)
                ->values();

            $publisherIds = Publisher::query()
                ->withCount([
                    'products as published_products_count' => static fn ($query) => $query->published(),
                ])
                ->orderByDesc('published_products_count')
                ->orderBy('name')
                ->limit(4)
                ->pluck('id')
                ->all();

            $popularPublishers = empty($publisherIds)
                ? collect()
                : Publisher::query()
                    ->withCount([
                        'products as published_products_count' => static fn ($query) => $query->published(),
                    ])
                    ->whereIn('id', $publisherIds)
                    ->orderByDesc('published_products_count')
                    ->get();

            return (string) view('components._homepage-catalog', [
                'sliders' => $sliders,
                'categories' => $homepageCategories,
                'newlyReleased' => $this->productService->latestProducts(
                    max(6, (int) ($this->settingService->get('homepage_newly_released_limit') ?: 12))
                ),
                'bestSellers' => $this->productService->categoryWiseBestSellers(3),
                'featuredCombos' => $this->offerService->featuredCombos(6),
                'featuredCampaigns' => $this->offerService->featuredCampaigns(6),
                'featuredOffers' => $this->offerService->homepage(6),
                'popularAuthors' => $this->popularAuthorService->homepage(4),
                'popularPublishers' => $popularPublishers,
                'preOrderProducts' => $this->preOrderService->homepage(2),
            ])->render();
        });

        return view('index', [
            'catalogHtml' => $catalogHtml,
            'lcpBannerUrl' => $lcpBannerUrl,
            'lcpMobileBannerUrl' => $lcpMobileBannerUrl,
            'recentlyViewed' => $this->recentlyViewedProductService->homepage($request, 4),
        ]);
    }
}

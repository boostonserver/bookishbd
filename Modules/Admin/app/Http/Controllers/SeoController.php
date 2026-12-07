<?php

declare(strict_types=1);

namespace Modules\Admin\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Author;
use App\Models\Category;
use App\Models\Product;
use App\Models\Publisher;
use App\Services\SeoService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SeoController extends Controller
{
    public function __construct(private readonly SeoService $seoService)
    {
    }

    /**
     * Display the comprehensive SEO & Webmaster Suite.
     */
    public function index(): View
    {
        $settings = $this->seoService->all();

        $counts = [
            'products' => Product::query()->published()->count(),
            'categories' => Category::query()->count(),
            'authors' => Author::query()->count(),
            'publishers' => Publisher::query()->count(),
            'pages' => 7,
        ];

        return view('admin::seo.index', compact('settings', 'counts'));
    }

    /**
     * Update SEO settings across tabs.
     */
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            // Meta
            'seo_meta_title' => ['nullable', 'string', 'max:255'],
            'seo_meta_description' => ['nullable', 'string', 'max:500'],
            'seo_meta_keywords' => ['nullable', 'string', 'max:500'],
            'seo_meta_robots' => ['nullable', 'string', 'max:50'],
            'seo_canonical_url' => ['nullable', 'url', 'max:255'],

            // Social / OpenGraph
            'seo_og_title' => ['nullable', 'string', 'max:255'],
            'seo_og_description' => ['nullable', 'string', 'max:500'],
            'seo_og_image_path' => ['nullable', 'string', 'max:500'],
            'seo_og_image_file' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:4096'],
            'seo_twitter_handle' => ['nullable', 'string', 'max:100'],
            'seo_twitter_card_type' => ['nullable', 'string', 'max:50'],

            // Webmaster & Tracking
            'seo_google_verification' => ['nullable', 'string', 'max:255'],
            'seo_bing_verification' => ['nullable', 'string', 'max:255'],
            'seo_pinterest_verification' => ['nullable', 'string', 'max:255'],
            'seo_ga4_id' => ['nullable', 'string', 'max:50'],
            'seo_gtm_id' => ['nullable', 'string', 'max:50'],
            'seo_facebook_pixel' => ['nullable', 'string', 'max:50'],

            // Robots
            'seo_robots_txt' => ['nullable', 'string', 'max:5000'],

            // Schema.org
            'seo_schema_type' => ['nullable', 'string', 'max:50'],
            'seo_schema_store_name' => ['nullable', 'string', 'max:255'],
            'seo_schema_phone' => ['nullable', 'string', 'max:50'],
            'seo_schema_price_range' => ['nullable', 'string', 'max:50'],
            'seo_schema_address' => ['nullable', 'string', 'max:255'],
            'seo_enable_product_schema' => ['nullable', 'string', 'in:0,1'],
            'seo_enable_breadcrumb_schema' => ['nullable', 'string', 'in:0,1'],

            // Custom Scripts
            'seo_custom_head_scripts' => ['nullable', 'string', 'max:10000'],
            'seo_custom_footer_scripts' => ['nullable', 'string', 'max:10000'],
        ]);

        $ogImage = $request->file('seo_og_image_file');

        $this->seoService->updateAll($validated, $ogImage);

        return back()->with('success', 'SEO ও ওয়েবমাস্টার সেটিংস সফলভাবে সংরক্ষিত হয়েছে।');
    }
}

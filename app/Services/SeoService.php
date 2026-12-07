<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Author;
use App\Models\Category;
use App\Models\Product;
use App\Models\Publisher;
use App\Models\Setting;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SeoService
{
    private const CACHE_KEY = 'granthobazar_seo_settings:v1';

    /**
     * Default fallback configuration values.
     */
    private const DEFAULTS = [
        'seo_meta_title' => 'গ্রন্থবাজার — বাংলাদেশের বিশ্বস্ত অনলাইন ইসলামিক ও রুচিশীল বইয়ের দোকান',
        'seo_meta_description' => 'গ্রন্থবাজার থেকে ঘরে বসেই অর্ডার করুন ইসলামিক বই, উপন্যাস, সাহিত্য ও শিক্ষণীয় পছন্দের বই। সারা বাংলাদেশে দ্রুততম হোম ডেলিভারি ও ক্যাশ অন ডেলিভারি সুবিধা।',
        'seo_meta_keywords' => 'বই, গ্রন্থবাজার, granthobazar, ইসলামিক বই, উপন্যাস, বইমেলা, buy books online bd, বইয়ের দোকান, rokomari alternative, বই অর্ডার',
        'seo_meta_robots' => 'index, follow',
        'seo_canonical_url' => '',
        
        // Social / OpenGraph
        'seo_og_title' => 'গ্রন্থবাজার — আপনার প্রিয় বইয়ের নির্ভরযোগ্য ঠিকানা',
        'seo_og_description' => 'সেরা মূল্যে পছন্দের সব বই কিনুন গ্রন্থবাজার থেকে। আকর্ষণীয় ডিসকাউন্ট ও সারাদেশে দ্রুততম হোম ডেলিভারি।',
        'seo_og_image' => '',
        'seo_twitter_handle' => '@granthobazar',
        'seo_twitter_card_type' => 'summary_large_image',

        // Webmaster & Tracking
        'seo_google_verification' => '',
        'seo_bing_verification' => '',
        'seo_pinterest_verification' => '',
        'seo_ga4_id' => '',
        'seo_gtm_id' => '',
        'seo_facebook_pixel' => '',

        // Robots.txt
        'seo_robots_txt' => "User-agent: *\nAllow: /\nDisallow: /admin/\nDisallow: /checkout/\nDisallow: /customer/\nDisallow: /cart/\n\nSitemap: %sitemap_url%",

        // Schema.org
        'seo_schema_type' => 'BookStore',
        'seo_schema_store_name' => 'Granthobazar',
        'seo_schema_phone' => '+8801XXXXXXXXX',
        'seo_schema_price_range' => '৳ - ৳৳৳',
        'seo_schema_address' => 'Dhaka, Bangladesh',
        'seo_enable_product_schema' => '1',
        'seo_enable_breadcrumb_schema' => '1',

        // Custom Scripts
        'seo_custom_head_scripts' => '',
        'seo_custom_footer_scripts' => '',
    ];

    /**
     * Get all SEO settings indexed by key.
     *
     * @return array<string, mixed>
     */
    public function all(): array
    {
        return Cache::rememberForever(self::CACHE_KEY, function (): array {
            $settings = Setting::query()->where('group', 'seo')->get()->keyBy('key');
            $data = [];

            foreach (self::DEFAULTS as $key => $default) {
                if ($settings->has($key)) {
                    $val = $settings->get($key)->value;
                    $data[$key] = ($val !== null && $val !== '') ? $val : $default;
                } else {
                    $data[$key] = $default;
                }
            }

            return $data;
        });
    }

    /**
     * Get a specific SEO setting with default fallback.
     */
    public function get(string $key, mixed $default = null): mixed
    {
        $all = $this->all();
        return $all[$key] ?? $default ?? (self::DEFAULTS[$key] ?? null);
    }

    /**
     * Update multiple SEO settings at once.
     *
     * @param array<string, mixed> $values
     * @param UploadedFile|null $ogImageFile
     */
    public function updateAll(array $values, ?UploadedFile $ogImageFile = null): void
    {
        if ($ogImageFile instanceof UploadedFile) {
            $path = app(\App\Services\Image\ImageOptimizationService::class)->storeOptimized(
                $ogImageFile,
                'seo',
                'public',
                1200,
                630,
                85,
                'webp'
            );
            $values['seo_og_image'] = $path;
        } elseif (!empty($values['seo_og_image_path'])) {
            $values['seo_og_image'] = $values['seo_og_image_path'];
        }

        foreach ($values as $key => $value) {
            Setting::query()->updateOrCreate(
                ['group' => 'seo', 'key' => $key],
                [
                    'value' => is_bool($value) ? ($value ? '1' : '0') : (string) $value,
                    'type' => 'string',
                    'is_public' => true,
                ]
            );
        }

        Cache::forget(self::CACHE_KEY);
    }

    /**
     * Generate dynamic robots.txt content.
     */
    public function getRobotsTxt(): string
    {
        $template = (string) $this->get('seo_robots_txt', self::DEFAULTS['seo_robots_txt']);
        $sitemapUrl = url('/sitemap.xml');

        return str_replace('%sitemap_url%', $sitemapUrl, $template);
    }

    /**
     * Generate XML Sitemap Index.
     */
    public function generateSitemapIndex(): string
    {
        $now = now()->toAtomString();

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . PHP_EOL;
        $xml .= '<sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . PHP_EOL;

        $subSitemaps = [
            url('/sitemap-products.xml'),
            url('/sitemap-categories.xml'),
            url('/sitemap-authors.xml'),
            url('/sitemap-publishers.xml'),
            url('/sitemap-pages.xml'),
        ];

        foreach ($subSitemaps as $loc) {
            $xml .= "  <sitemap>\n";
            $xml .= "    <loc>{$loc}</loc>\n";
            $xml .= "    <lastmod>{$now}</lastmod>\n";
            $xml .= "  </sitemap>\n";
        }

        $xml .= '</sitemapindex>';
        return $xml;
    }

    /**
     * Generate XML for all published Products/Books.
     */
    public function generateProductsSitemap(): string
    {
        $products = Product::query()->published()->select(['id', 'slug', 'updated_at'])->get();

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . PHP_EOL;
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . PHP_EOL;

        foreach ($products as $product) {
            $loc = route('products.show', $product->slug);
            $lastmod = ($product->updated_at ?? now())->toAtomString();
            $xml .= "  <url>\n";
            $xml .= "    <loc>{$loc}</loc>\n";
            $xml .= "    <lastmod>{$lastmod}</lastmod>\n";
            $xml .= "    <changefreq>weekly</changefreq>\n";
            $xml .= "    <priority>0.9</priority>\n";
            $xml .= "  </url>\n";
        }

        $xml .= '</urlset>';
        return $xml;
    }

    /**
     * Generate XML for Categories.
     */
    public function generateCategoriesSitemap(): string
    {
        $categories = Category::query()->select(['id', 'slug', 'updated_at'])->get();

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . PHP_EOL;
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . PHP_EOL;

        foreach ($categories as $cat) {
            $loc = route('categories.show', $cat->slug);
            $lastmod = ($cat->updated_at ?? now())->toAtomString();
            $xml .= "  <url>\n";
            $xml .= "    <loc>{$loc}</loc>\n";
            $xml .= "    <lastmod>{$lastmod}</lastmod>\n";
            $xml .= "    <changefreq>weekly</changefreq>\n";
            $xml .= "    <priority>0.8</priority>\n";
            $xml .= "  </url>\n";
        }

        $xml .= '</urlset>';
        return $xml;
    }

    /**
     * Generate XML for Authors.
     */
    public function generateAuthorsSitemap(): string
    {
        $authors = Author::query()->select(['id', 'slug', 'updated_at'])->get();

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . PHP_EOL;
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . PHP_EOL;

        foreach ($authors as $author) {
            $loc = route('authors.show', $author->slug);
            $lastmod = ($author->updated_at ?? now())->toAtomString();
            $xml .= "  <url>\n";
            $xml .= "    <loc>{$loc}</loc>\n";
            $xml .= "    <lastmod>{$lastmod}</lastmod>\n";
            $xml .= "    <changefreq>monthly</changefreq>\n";
            $xml .= "    <priority>0.7</priority>\n";
            $xml .= "  </url>\n";
        }

        $xml .= '</urlset>';
        return $xml;
    }

    /**
     * Generate XML for Publishers.
     */
    public function generatePublishersSitemap(): string
    {
        $publishers = Publisher::query()->select(['id', 'updated_at'])->get();

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . PHP_EOL;
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . PHP_EOL;

        foreach ($publishers as $pub) {
            $loc = route('publishers.show', $pub->id);
            $lastmod = ($pub->updated_at ?? now())->toAtomString();
            $xml .= "  <url>\n";
            $xml .= "    <loc>{$loc}</loc>\n";
            $xml .= "    <lastmod>{$lastmod}</lastmod>\n";
            $xml .= "    <changefreq>monthly</changefreq>\n";
            $xml .= "    <priority>0.7</priority>\n";
            $xml .= "  </url>\n";
        }

        $xml .= '</urlset>';
        return $xml;
    }

    /**
     * Generate XML for Static Pages.
     */
    public function generatePagesSitemap(): string
    {
        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . PHP_EOL;
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . PHP_EOL;

        $pages = [
            ['url' => url('/'), 'priority' => '1.0', 'freq' => 'daily'],
            ['url' => route('products.index'), 'priority' => '0.9', 'freq' => 'daily'],
            ['url' => route('authors.index'), 'priority' => '0.8', 'freq' => 'weekly'],
            ['url' => route('publishers.index'), 'priority' => '0.8', 'freq' => 'weekly'],
            ['url' => route('categories.index'), 'priority' => '0.8', 'freq' => 'weekly'],
            ['url' => route('offers.index'), 'priority' => '0.8', 'freq' => 'weekly'],
            ['url' => route('preorders.index'), 'priority' => '0.8', 'freq' => 'weekly'],
        ];

        foreach ($pages as $page) {
            $now = now()->toAtomString();
            $xml .= "  <url>\n";
            $xml .= "    <loc>{$page['url']}</loc>\n";
            $xml .= "    <lastmod>{$now}</lastmod>\n";
            $xml .= "    <changefreq>{$page['freq']}</changefreq>\n";
            $xml .= "    <priority>{$page['priority']}</priority>\n";
            $xml .= "  </url>\n";
        }

        $xml .= '</urlset>';
        return $xml;
    }
}

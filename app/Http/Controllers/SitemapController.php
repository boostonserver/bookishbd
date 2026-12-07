<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Services\SeoService;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function __construct(private readonly SeoService $seoService)
    {
    }

    /**
     * Return dynamic robots.txt.
     */
    public function robotsTxt(): Response
    {
        $content = $this->seoService->getRobotsTxt();

        return response($content, 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
        ]);
    }

    /**
     * Return main sitemap index.
     */
    public function sitemapIndex(): Response
    {
        $xml = $this->seoService->generateSitemapIndex();

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
        ]);
    }

    /**
     * Return products sitemap.
     */
    public function sitemapProducts(): Response
    {
        $xml = $this->seoService->generateProductsSitemap();

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
        ]);
    }

    /**
     * Return categories sitemap.
     */
    public function sitemapCategories(): Response
    {
        $xml = $this->seoService->generateCategoriesSitemap();

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
        ]);
    }

    /**
     * Return authors sitemap.
     */
    public function sitemapAuthors(): Response
    {
        $xml = $this->seoService->generateAuthorsSitemap();

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
        ]);
    }

    /**
     * Return publishers sitemap.
     */
    public function sitemapPublishers(): Response
    {
        $xml = $this->seoService->generatePublishersSitemap();

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
        ]);
    }

    /**
     * Return static pages sitemap.
     */
    public function sitemapPages(): Response
    {
        $xml = $this->seoService->generatePagesSitemap();

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
        ]);
    }
}

<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Models\Product;
use App\Services\Product\RecentlyViewedProductService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class TrackRecentlyViewedProduct
{
    public function __construct(
        private readonly RecentlyViewedProductService $recentlyViewed
    ) {}

    public function handle(Request $request, Closure $next): Response
    {
        /** @var Response $response */
        $response = $next($request);
        $product = $request->route('product');

        // Track only successfully rendered product pages. This avoids recording
        // products when the controller ultimately returns 404/403/etc.
        if ($response->isSuccessful() && $product instanceof Product) {
            $this->recentlyViewed->record($request, $product);
        }

        return $response;
    }
}

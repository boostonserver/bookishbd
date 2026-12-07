<?php

use App\Http\Controllers\AuthorController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\OfferController;
use App\Http\Controllers\OrderTrackingController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductSearchController;
use App\Http\Controllers\PreOrderController;
use App\Http\Controllers\PublisherController;
use App\Http\Controllers\TranslatorController;
use Illuminate\Support\Facades\Route;


Route::middleware('theme')->group(function (): void {
    Route::get('/', IndexController::class)->name('index');

    Route::controller(ProductController::class)
        ->prefix('products')
        ->name('products.')
        ->group(function (): void {
            Route::get('/', 'index')
                ->name('index');

            Route::get('/{product:slug}', 'show')
                ->middleware(\App\Http\Middleware\TrackRecentlyViewedProduct::class)
                ->name('show');

            Route::get('/{product:slug}/sample-preview', 'samplePreview')
                ->name('sample-preview');
        });

    Route::get('/pre-orders', [PreOrderController::class, 'index'])
        ->name('preorders.index');

    Route::get('/search', ProductSearchController::class)
        ->name('search');

    Route::controller(AuthorController::class)
        ->prefix('authors')
        ->name('authors.')
        ->group(function (): void {
            Route::get('/', 'index')->name('index');
            Route::get('/{author:slug}', 'show')->name('show');
        });

    Route::controller(PublisherController::class)
        ->prefix('publishers')
        ->name('publishers.')
        ->group(function (): void {
            Route::get('/', 'index')->name('index');
            Route::get('/{publisher}', 'show')->name('show');
        });

    Route::controller(TranslatorController::class)
        ->prefix('translators')
        ->name('translators.')
        ->group(function (): void {
            Route::get('/', 'index')->name('index');
            Route::get('/{translator:slug}', 'show')->name('show');
        });

    // FOLLOW / UNFOLLOW TOGGLES
    Route::post('/follow/author/{author:slug}', [\App\Http\Controllers\FollowController::class, 'toggleAuthor'])
        ->name('follow.author');
    Route::post('/follow/publisher/{publisher}', [\App\Http\Controllers\FollowController::class, 'togglePublisher'])
        ->name('follow.publisher');

    // WISHLIST TOGGLE
    Route::post('/wishlist/toggle/{product}', [\Modules\Customer\Http\Controllers\WishlistController::class, 'toggle'])
        ->name('wishlist.toggle');

    // CHECKOUT
    Route::controller(CategoryController::class)
        ->name('categories.')
        ->prefix('/categories')
        ->group(function (): void {
            Route::get('/', 'index')->name('index');
            Route::get('/{category:slug}', 'show')->name('show');
        });

    // OFFERS
    Route::get('/offers/publishers', [\App\Http\Controllers\PublisherOfferController::class, 'index'])
        ->name('offers.publishers');
    Route::get('/offers/publishers/{offer:slug}', [\App\Http\Controllers\PublisherOfferController::class, 'show'])
        ->name('offers.publishers.show');

    Route::controller(OfferController::class)
        ->prefix('offers')
        ->name('offers.')
        ->group(function (): void {
            Route::get('/', 'index')->name('index');

            Route::get('/{offer:slug}', 'show')
                ->name('show');
        });

    // CHECKOUT
    Route::controller(CheckoutController::class)
        ->name('checkout.')
        ->prefix('/checkout')
        ->group(function (): void {
            Route::get('/', 'show')
                ->name('show');
            Route::post('/buy-now/{product}', 'buyNow')
                ->name('buy-now');
            Route::post('/quote', 'quote')
                ->middleware('throttle:checkout')
                ->name('quote');
            Route::post('/orders', 'store')
                ->middleware('throttle:checkout')
                ->name('store');
        });

    // ORDERS & LIVE TRACKING
    Route::controller(OrderTrackingController::class)
        ->name('orders.')
        ->group(function (): void {
            Route::get('/orders/track-order', 'show')
                ->name('track');
            Route::post('/orders/track-order', 'lookup')
                ->middleware('throttle:order-tracking')
                ->name('track.lookup');

            // Short URL Aliases
            Route::get('/track-order', 'show');
            Route::post('/track-order', 'lookup')
                ->middleware('throttle:order-tracking');

            Route::get('/orders/{order}/invoice', 'invoice')
                ->name('invoice');
        });

    // PAYMENT GATEWAYS & RECOVERY
    Route::controller(\App\Http\Controllers\PaymentController::class)
        ->name('payments.')
        ->prefix('/payment')
        ->group(function (): void {
            Route::get('/bkash/callback', 'bkashCallback')
                ->name('bkash.callback');
            Route::get('/orders/{order}', 'status')
                ->name('status');
            Route::post('/orders/{order}/retry-bkash', 'retryBkash')
                ->name('bkash.retry');
            Route::post('/orders/{order}/switch-method', 'switchMethod')
                ->name('switch');
        });

    Route::get('/orders/{order}/payments/{payment}/proof', [\App\Http\Controllers\PaymentController::class, 'proof'])
        ->name('orders.payments.proof');

    // EMAIL VERIFICATION (DIRECT FALLBACK)
    Route::get('/verify-email/{id}/{hash}', \Modules\Customer\Http\Controllers\Auth\VerifyEmailController::class)
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');

    // CMS PAGES & LEGAL POLICIES
    Route::controller(\App\Http\Controllers\PageController::class)->group(function (): void {
        Route::get('/terms', 'terms')->name('pages.terms');
        Route::get('/privacy-policy', 'privacy')->name('pages.privacy');
        Route::get('/return-policy', 'returns')->name('pages.returns');
        Route::get('/pages/{slug}', 'show')->name('pages.show');
        Route::get('/api/policies/{type}', 'policyJson')->name('pages.policy-json');
    });

    // Other frontend routes...
    require __DIR__ . '/cart.php';
});

// Dynamic SEO Robots.txt & XML Sitemaps
Route::controller(\App\Http\Controllers\SitemapController::class)->group(function (): void {
    Route::get('/robots.txt', 'robotsTxt')->name('seo.robots');
    Route::get('/sitemap.xml', 'sitemapIndex')->name('seo.sitemap.index');
    Route::get('/sitemap-products.xml', 'sitemapProducts')->name('seo.sitemap.products');
    Route::get('/sitemap-categories.xml', 'sitemapCategories')->name('seo.sitemap.categories');
    Route::get('/sitemap-authors.xml', 'sitemapAuthors')->name('seo.sitemap.authors');
    Route::get('/sitemap-publishers.xml', 'sitemapPublishers')->name('seo.sitemap.publishers');
    Route::get('/sitemap-pages.xml', 'sitemapPages')->name('seo.sitemap.pages');
});

// Universal Storage Fallback Route (Serves uploaded assets seamlessly even on shared hosting without symlinks)
Route::get('/storage/{path}', function (string $path) {
    $cleanPath = ltrim($path, '/');
    $fullPath = storage_path('app/public/' . $cleanPath);

    if (!file_exists($fullPath) || !is_file($fullPath)) {
        $altPath = storage_path('app/' . $cleanPath);
        if (file_exists($altPath) && is_file($altPath)) {
            $fullPath = $altPath;
        } else {
            abort(404);
        }
    }

    $mimeType = @mime_content_type($fullPath) ?: 'application/octet-stream';

    return response()->file($fullPath, [
        'Content-Type' => $mimeType,
        'Cache-Control' => 'public, max-age=31536000',
    ]);
})->where('path', '.*')->name('storage.serve');


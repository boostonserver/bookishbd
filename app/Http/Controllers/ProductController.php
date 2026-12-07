<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\Storefront\IndexProductRequest;
use App\Models\Product;
use App\Services\PreOrder\PreOrderService;
use App\Services\Product\ProductService;
use Illuminate\Http\Request;
use Illuminate\View\View;

final class ProductController extends Controller
{
    public function __construct(
        private readonly ProductService $products,
        private readonly PreOrderService $preOrders,
        private readonly \App\Services\Offer\OfferPricingService $offerPricing,
    ) {
    }

    public function index(IndexProductRequest $request): View
    {
        $validated = $request->validated();

        $perPage = (int) ($validated['per_page'] ?? 24);

        $filters = [
            'search' => $validated['search'] ?? null,
            'category' => $validated['category'] ?? null,
            'min_price' => $validated['min_price'] ?? null,
            'max_price' => $validated['max_price'] ?? null,
            'stock' => $validated['stock'] ?? null,
            'min_rating' => $validated['min_rating'] ?? null,
            'sort' => $validated['sort'] ?? 'newest',
        ];

        $catalogData = $this->products->storefrontAllProducts(
            $filters,
            $perPage
        );

        $featuredCombos = app(\App\Services\Offer\StorefrontOfferService::class)->featuredCombos(4);

        return view(
            'products.index',
            [
                ...$catalogData,
                'featuredCombos' => $featuredCombos,
            ]
        );
    }

    public function show(Product $product, Request $request): View
    {
        $data = $this->products->storefrontDetails($product);

        $resolvedProduct = $data['product'];

        $maximumOrderQuantity = $this->preOrders->isPreOrder($resolvedProduct)
            ? $this->preOrders->maximumPurchasable(
                $resolvedProduct,
                $request->user('customer')?->getKey(),
            )
            : (
                !$resolvedProduct->track_inventory
                || $resolvedProduct->allow_backorder
                ? 20
                : max(
                    0,
                    min(
                        20,
                        (int) $resolvedProduct->stock_quantity
                    )
                )
            );

        $offerQuote = $this->offerPricing->quoteProduct($resolvedProduct);
        $productCombos = app(\App\Services\Offer\StorefrontOfferService::class)->forProduct((int) $resolvedProduct->id);

        return view('products.show', [
            ...$data,
            'maximumOrderQuantity' => $maximumOrderQuantity,
            'offerQuote' => $offerQuote,
            'productCombos' => $productCombos,
        ]);
    }

    public function samplePreview(Product $product): \Symfony\Component\HttpFoundation\Response
    {
        if (empty($product->sample_pdf)) {
            abort(404, 'Sample PDF not found for this book.');
        }

        $disk = \Illuminate\Support\Facades\Storage::disk('public');

        if (! $disk->exists($product->sample_pdf)) {
            abort(404, 'Sample file does not exist on disk.');
        }

        $path = $disk->path($product->sample_pdf);
        $headers = [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . \Illuminate\Support\Str::slug($product->name) . '-sample.pdf"',
            'Cache-Control' => 'private, no-transform, max-age=86400',
            'X-Content-Type-Options' => 'nosniff',
        ];

        return response()->file($path, $headers);
    }
}
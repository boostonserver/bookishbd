<?php

declare(strict_types=1);

namespace App\View\Components;

use App\Models\Product;
use App\Services\Offer\OfferPricingService;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

final class ProductOfferPrice extends Component
{
    public function __construct(
        public Product $product,
        public int $quantity = 1
    ) {}

    public function render(): View
    {
        $quote = app(OfferPricingService::class)->quoteProduct(
            $this->product,
            $this->quantity
        );

        return view('components.product-offer-price', compact('quote'));
    }
}

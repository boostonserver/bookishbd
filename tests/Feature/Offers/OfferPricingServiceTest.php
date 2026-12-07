<?php

declare(strict_types=1);

namespace Tests\Feature\Offers;

use App\Enums\DiscountMethod;
use App\Enums\OfferKind;
use App\Enums\OfferStatus;
use App\Models\Offer;
use App\Models\Product;
use App\Services\Offer\OfferPricingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

final class OfferPricingServiceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Cache::flush();
        $this->travelTo(now()->startOfMinute());
    }

    public function test_it_applies_the_best_product_percentage_discount(): void
    {
        $product = $this->product('BOOK-001', '1000.00');
        $lowerPriority = $this->specialOffer('Ten percent', '10.0000', 5);
        $best = $this->specialOffer('Fifteen percent', '15.0000', 10);
        $lowerPriority->products()->attach($product);
        $best->products()->attach($product);

        $quote = app(OfferPricingService::class)->quoteProduct($product, 1);

        $this->assertTrue($quote->hasDiscount());
        $this->assertSame($best->getKey(), $quote->offer?->getKey());
        $this->assertSame('1000.00', $quote->originalTotal());
        $this->assertSame('850.00', $quote->finalTotal());
        $this->assertSame('150.00', $quote->discount());
    }

    public function test_it_respects_minimum_quantity_and_sale_product_exclusion(): void
    {
        $product = $this->product('BOOK-002', '800.00', '1000.00');
        $offer = $this->specialOffer('Bulk special', '20.0000', 1, minimumQuantity: 2);
        $offer->products()->attach($product);

        $oneItemQuote = app(OfferPricingService::class)->quoteProduct($product, 1);
        $twoItemQuote = app(OfferPricingService::class)->quoteProduct($product, 2);

        $this->assertFalse($oneItemQuote->hasDiscount());
        $this->assertFalse($twoItemQuote->hasDiscount());
    }

    public function test_it_quotes_multiple_complete_combo_sets(): void
    {
        $first = $this->product('BOOK-003', '600.00');
        $second = $this->product('BOOK-004', '400.00');
        $combo = Offer::query()->create([
            'name' => 'Reader starter combo',
            'kind' => OfferKind::Combo,
            'status' => OfferStatus::Active,
            'discount_method' => DiscountMethod::FixedPrice,
            'discount_value' => '800.0000',
            'currency' => 'BDT',
            'minimum_quantity' => 1,
            'priority' => 10,
            'starts_at' => now()->subMinute(),
        ]);
        $combo->comboItems()->createMany([
            ['product_id' => $first->getKey(), 'quantity' => 1, 'sort_order' => 0],
            ['product_id' => $second->getKey(), 'quantity' => 1, 'sort_order' => 1],
        ]);

        $quote = app(OfferPricingService::class)->bestComboQuote([
            ['product' => $first, 'quantity' => 2],
            ['product' => $second, 'quantity' => 2],
        ]);

        $this->assertNotNull($quote);
        $this->assertSame(2, $quote->sets);
        $this->assertSame('2000.00', $quote->originalTotal());
        $this->assertSame('1600.00', $quote->finalTotal());
        $this->assertSame('400.00', $quote->discount());
    }

    public function test_fixed_amount_discount_is_applied_per_product_unit(): void
    {
        $product = $this->product('BOOK-005', '500.00');
        $offer = Offer::query()->create([
            'name' => 'Unit saving',
            'kind' => OfferKind::SpecialDiscount,
            'status' => OfferStatus::Active,
            'discount_method' => DiscountMethod::FixedAmount,
            'discount_value' => '50.0000',
            'currency' => 'BDT',
            'minimum_quantity' => 1,
            'priority' => 1,
            'starts_at' => now()->subMinute(),
        ]);
        $offer->products()->attach($product);

        $quote = app(OfferPricingService::class)->quoteProduct($product, 3);

        $this->assertSame('1500.00', $quote->originalTotal());
        $this->assertSame('1350.00', $quote->finalTotal());
        $this->assertSame('150.00', $quote->discount());
    }

    public function test_combo_sets_are_limited_by_available_inventory(): void
    {
        $first = $this->product('BOOK-006', '600.00');
        $second = $this->product('BOOK-007', '400.00');
        $second->update(['stock_quantity' => 1]);

        $combo = Offer::query()->create([
            'name' => 'Inventory-aware combo',
            'kind' => OfferKind::Combo,
            'status' => OfferStatus::Active,
            'discount_method' => DiscountMethod::FixedPrice,
            'discount_value' => '800.0000',
            'currency' => 'BDT',
            'minimum_quantity' => 1,
            'priority' => 10,
            'starts_at' => now()->subMinute(),
        ]);
        $combo->comboItems()->createMany([
            ['product_id' => $first->getKey(), 'quantity' => 1, 'sort_order' => 0],
            ['product_id' => $second->getKey(), 'quantity' => 1, 'sort_order' => 1],
        ]);

        $quote = app(OfferPricingService::class)->bestComboQuote([
            ['product' => $first, 'quantity' => 3],
            ['product' => $second->fresh(), 'quantity' => 3],
        ]);

        $this->assertNotNull($quote);
        $this->assertSame(1, $quote->sets);
        $this->assertSame('1000.00', $quote->originalTotal());
        $this->assertSame('800.00', $quote->finalTotal());
    }

    private function product(
        string $sku,
        string $price,
        ?string $compareAtPrice = null
    ): Product {
        return Product::query()->create([
            'name' => 'Product '.$sku,
            'sku' => $sku,
            'type' => 'simple',
            'status' => 'active',
            'currency' => 'BDT',
            'price' => $price,
            'compare_at_price' => $compareAtPrice,
            'track_inventory' => true,
            'stock_quantity' => 100,
            'low_stock_threshold' => 5,
            'allow_backorder' => false,
            'published_at' => now()->subMinute(),
        ]);
    }

    private function specialOffer(
        string $name,
        string $percentage,
        int $priority,
        int $minimumQuantity = 1
    ): Offer {
        return Offer::query()->create([
            'name' => $name,
            'kind' => OfferKind::SpecialDiscount,
            'status' => OfferStatus::Active,
            'discount_method' => DiscountMethod::Percentage,
            'discount_value' => $percentage,
            'currency' => 'BDT',
            'minimum_quantity' => $minimumQuantity,
            'priority' => $priority,
            'starts_at' => now()->subMinute(),
        ]);
    }
}

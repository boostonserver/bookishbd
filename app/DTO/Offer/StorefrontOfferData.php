<?php

declare(strict_types=1);

namespace App\DTO\Offer;

use App\DTO\Offer\ProductOfferQuote;
use App\Enums\DiscountMethod;
use App\Enums\OfferKind;
use App\Models\Offer;
use App\Models\Product;
use Illuminate\Support\Collection;

final readonly class StorefrontOfferData
{
    /**
     * @param Collection<int, Product> $products
     * @param Collection<int, ProductOfferQuote> $productQuotes
     */
    public function __construct(
        public Offer $offer,
        public Collection $products,
        public Collection $productQuotes,
        public ?ComboOfferQuote $comboQuote,
        public int $eligibleProductCount,
    ) {}

    public function isCombo(): bool
    {
        return $this->offer->kind === OfferKind::Combo;
    }

    public function isPublisher(): bool
    {
        return $this->offer->kind === OfferKind::Publisher;
    }

    public function url(): string
    {
        return $this->isPublisher()
            ? route('offers.publishers.show', $this->offer->slug)
            : route('offers.show', $this->offer);
    }

    public function isInStock(): bool
    {
        if ($this->isCombo()) {
            return $this->comboQuote?->isInStock ?? false;
        }

        return $this->eligibleProductCount > 0;
    }

    /** @return array<int> */
    public function outOfStockProductIds(): array
    {
        return $this->comboQuote?->outOfStockProductIds ?? [];
    }

    public function hasCustomImage(): bool
    {
        return filled($this->offer->image);
    }

    public function customImageUrl(): ?string
    {
        return $this->offer->image_url;
    }

    public function badge(): string
    {
        if (filled($this->offer->badge_text)) {
            return to_bn_number((string) $this->offer->badge_text);
        }

        return match ($this->offer->discount_method) {
            DiscountMethod::Percentage => to_bn_number($this->trimDecimal($this->offer->discount_value)).'% ছাড়',
            DiscountMethod::FixedAmount => $this->currencyPrefix()
                .to_bn_number(number_format((float) $this->offer->discount_value, 0))
                .' ছাড়',
            DiscountMethod::FixedPrice => 'বিশেষ অফার মূল্য',
        };
    }

    public function kindLabel(): string
    {
        if ($this->isCombo()) {
            return 'কম্বো অফার';
        }

        if ($this->isPublisher()) {
            return 'প্রকাশনী অফার';
        }

        return 'বিশেষ ছাড়';
    }

    public function pricingLabel(): string
    {
        if ($this->isCombo()) {
            return $this->offer->minimum_quantity > 1
                ? $this->offer->minimum_quantity.' সেটের অফার মূল্য'
                : 'কম্বো মূল্য';
        }

        return $this->offer->minimum_quantity > 1
            ? $this->offer->minimum_quantity.'টি কিনলে'
            : 'অফার মূল্য';
    }

    public function currentPrice(): ?string
    {
        if ($this->comboQuote !== null) {
            return $this->currencyPrefix().to_bn_number(number_format(
                (float) $this->comboQuote->finalTotal(),
                $this->comboQuote->decimals
            ));
        }

        $quote = $this->bestProductQuote();

        if ($quote === null) {
            return null;
        }

        return $this->currencyPrefix().to_bn_number(number_format(
            (float) $quote->finalTotal(),
            $quote->decimals
        ));
    }

    public function originalPrice(): ?string
    {
        if ($this->comboQuote !== null) {
            return $this->currencyPrefix().to_bn_number(number_format(
                (float) $this->comboQuote->originalTotal(),
                $this->comboQuote->decimals
            ));
        }

        $quote = $this->bestProductQuote();

        if ($quote === null || ! $quote->hasDiscount()) {
            return null;
        }

        return $this->currencyPrefix().to_bn_number(number_format(
            (float) $quote->originalTotal(),
            $quote->decimals
        ));
    }

    public function savings(): ?string
    {
        if ($this->comboQuote !== null) {
            return $this->currencyPrefix().to_bn_number(number_format(
                (float) $this->comboQuote->discount(),
                $this->comboQuote->decimals
            ));
        }

        $quote = $this->bestProductQuote();

        if ($quote === null || ! $quote->hasDiscount()) {
            return null;
        }

        return $this->currencyPrefix().to_bn_number(number_format(
            (float) $quote->discount(),
            $quote->decimals
        ));
    }

    /** @return array<int, string> */
    public function imageUrls(int $limit = 3): array
    {
        return $this->products
            ->take(max(1, $limit))
            ->map(static function (Product $product): ?string {
                $image = $product->primaryImage;

                return $image?->url;
            })
            ->filter()
            ->values()
            ->all();
    }

    public function productCountLabel(): string
    {
        if ($this->isCombo()) {
            return to_bn_number($this->eligibleProductCount).'টি পণ্যের কম্বো';
        }

        return to_bn_number($this->eligibleProductCount).'টি বই';
    }

    public function availabilityLabel(): string
    {
        if ($this->offer->ends_at !== null) {
            return 'শেষ হবে '.$this->offer->ends_at
                ->timezone(config('app.timezone'))
                ->format('d M Y');
        }

        return 'সীমিত সময়ের অফার';
    }

    public function currencyPrefix(): string
    {
        return strtoupper((string) $this->offer->currency) === 'BDT'
            ? '৳ '
            : strtoupper((string) $this->offer->currency).' ';
    }

    private function bestProductQuote(): ?ProductOfferQuote
    {
        return $this->productQuotes
            ->filter(static fn (ProductOfferQuote $quote): bool => $quote->hasDiscount())
            ->sortBy('finalTotalMinor')
            ->first();
    }

    private function trimDecimal(int|float|string $value): string
    {
        return rtrim(rtrim(number_format((float) $value, 4, '.', ''), '0'), '.');
    }
}

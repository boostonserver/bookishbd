<?php

declare(strict_types=1);

namespace App\DTO\Offer;

use App\Models\Offer;
use App\Support\Money;

final readonly class ProductOfferQuote
{
    public function __construct(
        public int $productId,
        public int $quantity,
        public string $currency,
        public int $originalTotalMinor,
        public int $finalTotalMinor,
        public int $discountMinor,
        public ?Offer $offer,
        public int $decimals = 2,
    ) {}

    public function hasDiscount(): bool
    {
        return $this->discountMinor > 0 && $this->offer !== null;
    }

    public function originalTotal(): string
    {
        return Money::fromMinor($this->originalTotalMinor, $this->decimals);
    }

    public function finalTotal(): string
    {
        return Money::fromMinor($this->finalTotalMinor, $this->decimals);
    }

    public function discount(): string
    {
        return Money::fromMinor($this->discountMinor, $this->decimals);
    }


    public function originalUnitPrice(): string
    {
        return Money::fromMinor(
            intdiv(
                $this->originalTotalMinor + intdiv(max(1, $this->quantity), 2),
                max(1, $this->quantity)
            ),
            $this->decimals
        );
    }

    public function currencyPrefix(): string
    {
        return strtoupper($this->currency) === 'BDT'
            ? '৳ '
            : strtoupper($this->currency).' ';
    }

    public function finalUnitPrice(): string
    {
        return Money::fromMinor(
            intdiv(
                $this->finalTotalMinor + intdiv(max(1, $this->quantity), 2),
                max(1, $this->quantity)
            ),
            $this->decimals
        );
    }
}

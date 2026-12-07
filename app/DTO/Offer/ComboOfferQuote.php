<?php

declare(strict_types=1);

namespace App\DTO\Offer;

use App\Models\Offer;
use App\Support\Money;

final readonly class ComboOfferQuote
{
    /**
     * @param array<int, array{product_id:int, quantity_per_set:int, total_quantity:int}> $items
     */
    public function __construct(
        public Offer $offer,
        public int $sets,
        public string $currency,
        public int $originalTotalMinor,
        public int $finalTotalMinor,
        public int $discountMinor,
        public array $items,
        public int $decimals = 2,
        public bool $isInStock = true,
        public array $outOfStockProductIds = [],
    ) {}

    public function isInStock(): bool
    {
        return $this->isInStock;
    }

    public function isProductOutOfStock(int $productId): bool
    {
        return in_array($productId, $this->outOfStockProductIds, true);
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
}

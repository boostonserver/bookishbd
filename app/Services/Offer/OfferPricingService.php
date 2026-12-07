<?php

declare(strict_types=1);

namespace App\Services\Offer;

use App\DTO\Offer\ComboOfferQuote;
use App\DTO\Offer\ProductOfferQuote;
use App\Enums\DiscountMethod;
use App\Enums\OfferKind;
use App\Enums\ProductStatus;
use App\Models\Offer;
use App\Models\Product;
use App\Services\PreOrder\PreOrderService;
use App\Support\Money;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use InvalidArgumentException;

final class OfferPricingService
{
    public function __construct(
        private readonly ?PreOrderService $preOrders = null
    ) {
    }

    /** @var array<string, Collection<int, Offer>> */
    private array $runtimeOffers = [];

    public function quoteProduct(
        Product|string|int $product,
        int $quantity = 1,
        ?CarbonInterface $at = null
    ): ProductOfferQuote {
        if ($quantity < 1) {
            throw new InvalidArgumentException('Quantity must be at least one.');
        }

        if (is_string($product) || is_int($product)) {
            $product = Product::query()
                ->with(['categories:id'])
                ->where('slug', (string) $product)
                ->orWhere('id', $product)
                ->firstOrFail();
        }

        $at ??= now();
        $product->loadMissing('categories:id');

        $decimals = $this->currencyDecimals($product->currency);

        // Store standard selling total
        $currentStoreUnitPriceMinor = Money::toMinor($product->price, $decimals);
        $currentStoreTotalMinor = $currentStoreUnitPriceMinor * $quantity;

        // Regular (MRP) unit price used as base for offer discount calculation
        $regularUnitPrice = $product->compare_at_price && (float) $product->compare_at_price > 0
            ? $product->compare_at_price
            : $product->price;
        $regularUnitPriceMinor = Money::toMinor($regularUnitPrice, $decimals);
        $regularTotalMinor = $regularUnitPriceMinor * $quantity;

        $bestOffer = null;
        $bestDiscountMinor = 0;
        $bestFinalTotalMinor = $currentStoreTotalMinor;

        if (! $this->isPublishedProduct($product, $at)) {
            return new ProductOfferQuote(
                productId: (int) $product->getKey(),
                quantity: $quantity,
                currency: $product->currency,
                originalTotalMinor: $regularTotalMinor,
                finalTotalMinor: $currentStoreTotalMinor,
                discountMinor: 0,
                offer: null,
                decimals: $decimals,
            );
        }

        $activeOffers = $this->activeOffers($at);

        // Priority 1: Special Discount Offers (1st Priority)
        $specialOffers = $activeOffers->filter(
            fn (Offer $offer): bool => $offer->kind === OfferKind::SpecialDiscount
        );

        foreach ($specialOffers as $offer) {
            if (! $this->offerMatchesProduct($offer, $product)) {
                continue;
            }

            if (! $offer->applies_to_sale_products && $this->isAlreadyOnSale($product, $decimals)) {
                continue;
            }

            if ($quantity < $offer->minimum_quantity) {
                continue;
            }

            if ($offer->currency !== $product->currency) {
                continue;
            }

            // Calculate discount on Regular Price (MRP)
            $discountFromRegularMinor = $this->calculateDiscount(
                $offer,
                $regularTotalMinor,
                $quantity,
                $decimals
            );

            $offerPriceMinor = max(0, $regularTotalMinor - $discountFromRegularMinor);
            $effectiveSavingMinor = $regularTotalMinor - $offerPriceMinor;

            if ($effectiveSavingMinor > $bestDiscountMinor) {
                $bestOffer = $offer;
                $bestDiscountMinor = $effectiveSavingMinor;
                $bestFinalTotalMinor = $offerPriceMinor;
                continue;
            }

            if (
                $effectiveSavingMinor === $bestDiscountMinor
                && $effectiveSavingMinor > 0
                && $bestOffer !== null
                && $offer->priority > $bestOffer->priority
            ) {
                $bestOffer = $offer;
                $bestDiscountMinor = $effectiveSavingMinor;
                $bestFinalTotalMinor = $offerPriceMinor;
            }
        }

        // Priority 2: Publisher Offers (Only if no Special Discount applied to this product)
        if ($bestOffer === null) {
            $publisherOffers = $activeOffers->filter(
                fn (Offer $offer): bool => $offer->kind === OfferKind::Publisher
            );

            foreach ($publisherOffers as $offer) {
                if (! $this->offerMatchesProduct($offer, $product)) {
                    continue;
                }

                if (! $offer->applies_to_sale_products && $this->isAlreadyOnSale($product, $decimals)) {
                    continue;
                }

                if ($quantity < $offer->minimum_quantity) {
                    continue;
                }

                if ($offer->currency !== $product->currency) {
                    continue;
                }

                $discountFromRegularMinor = $this->calculateDiscount(
                    $offer,
                    $regularTotalMinor,
                    $quantity,
                    $decimals
                );

                $offerPriceMinor = max(0, $regularTotalMinor - $discountFromRegularMinor);
                $effectiveSavingMinor = $regularTotalMinor - $offerPriceMinor;

                if ($effectiveSavingMinor > $bestDiscountMinor) {
                    $bestOffer = $offer;
                    $bestDiscountMinor = $effectiveSavingMinor;
                    $bestFinalTotalMinor = $offerPriceMinor;
                    continue;
                }

                if (
                    $effectiveSavingMinor === $bestDiscountMinor
                    && $effectiveSavingMinor > 0
                    && $bestOffer !== null
                    && $offer->priority > $bestOffer->priority
                ) {
                    $bestOffer = $offer;
                    $bestDiscountMinor = $effectiveSavingMinor;
                    $bestFinalTotalMinor = $offerPriceMinor;
                }
            }
        }

        return new ProductOfferQuote(
            productId: (int) $product->getKey(),
            quantity: $quantity,
            currency: $product->currency,
            originalTotalMinor: $regularTotalMinor,
            finalTotalMinor: $bestOffer !== null ? $bestFinalTotalMinor : $currentStoreTotalMinor,
            discountMinor: $bestOffer !== null ? $bestDiscountMinor : 0,
            offer: $bestOffer,
            decimals: $decimals,
        );
    }

    public function quoteProductForOffer(
        Product $product,
        Offer $offer,
        int $quantity = 1,
        ?CarbonInterface $at = null
    ): ProductOfferQuote {
        if ($quantity < 1) {
            throw new InvalidArgumentException('Quantity must be at least one.');
        }

        $at ??= now();
        $product->loadMissing('categories:id');
        $offer->loadMissing(['products:id', 'categories:id']);

        $decimals = $this->currencyDecimals($product->currency);

        $currentStoreUnitPriceMinor = Money::toMinor($product->price, $decimals);
        $currentStoreTotalMinor = $currentStoreUnitPriceMinor * $quantity;

        // Base price is regular price (MRP)
        $regularUnitPrice = $product->compare_at_price && (float) $product->compare_at_price > 0
            ? $product->compare_at_price
            : $product->price;
        $regularUnitPriceMinor = Money::toMinor($regularUnitPrice, $decimals);
        $regularTotalMinor = $regularUnitPriceMinor * $quantity;

        $discountMinor = 0;
        $finalTotalMinor = $currentStoreTotalMinor;

        $eligible = in_array($offer->kind, [OfferKind::SpecialDiscount, OfferKind::Publisher], true)
            && $offer->isCurrentlyActive($at)
            && $this->isPublishedProduct($product, $at)
            && $this->offerMatchesProduct($offer, $product)
            && $quantity >= $offer->minimum_quantity
            && $offer->currency === $product->currency
            && ($offer->applies_to_sale_products || ! $this->isAlreadyOnSale($product, $decimals));

        if ($eligible) {
            $discountFromRegularMinor = $this->calculateDiscount(
                $offer,
                $regularTotalMinor,
                $quantity,
                $decimals
            );
            $offerPriceMinor = max(0, $regularTotalMinor - $discountFromRegularMinor);
            $discountMinor = $regularTotalMinor - $offerPriceMinor;
            $finalTotalMinor = $offerPriceMinor;
        }

        return new ProductOfferQuote(
            productId: (int) $product->getKey(),
            quantity: $quantity,
            currency: $product->currency,
            originalTotalMinor: $regularTotalMinor,
            finalTotalMinor: $finalTotalMinor,
            discountMinor: $discountMinor,
            offer: $discountMinor > 0 ? $offer : null,
            decimals: $decimals,
        );
    }

    /**
     * @param Collection<int, Product> $products
     * @return Collection<int, ProductOfferQuote>
     */
    public function quoteProductsForOffer(
        Collection $products,
        Offer $offer,
        int $quantity = 1,
        ?CarbonInterface $at = null
    ): Collection {
        $products->loadMissing('categories:id');
        $offer->loadMissing(['products:id', 'categories:id']);

        return $products->mapWithKeys(
            fn (Product $product): array => [
                $product->getKey() => $this->quoteProductForOffer(
                    $product,
                    $offer,
                    $quantity,
                    $at
                ),
            ]
        );
    }

    public function quoteComboOffer(
        Offer $offer,
        int $sets = 1,
        ?CarbonInterface $at = null,
        bool $requireInStock = true
    ): ?ComboOfferQuote {
        if ($sets < 1) {
            throw new InvalidArgumentException('Combo sets must be at least one.');
        }

        $at ??= now();
        $offer->loadMissing([
            'comboItems.product.primaryImage',
            'comboItems.product.categories:id,name,slug',
        ]);

        if (
            $offer->kind !== OfferKind::Combo
            || ! $offer->isCurrentlyActive($at)
            || $offer->comboItems->count() < 2
            || $sets < $offer->minimum_quantity
        ) {
            return null;
        }

        $currency = null;
        $decimals = 2;
        $originalTotalMinor = 0;
        $items = [];
        $isInStock = true;
        $outOfStockProductIds = [];

        foreach ($offer->comboItems as $comboItem) {
            $product = $comboItem->product;

            if ($product === null || ! $this->isPublishedProduct($product, $at)) {
                return null;
            }

            $requiredQuantity = $comboItem->quantity * $sets;

            if ($this->preOrders?->isPreOrder($product)) {
                $config = $product->preOrderConfiguration;
                if ($config === null || ! $this->preOrders->acceptsOrders($config)) {
                    $isInStock = false;
                    $outOfStockProductIds[] = (int) $product->getKey();
                }
            } elseif (
                $product->track_inventory
                && ! $product->allow_backorder
                && $product->stock_quantity < $requiredQuantity
            ) {
                $isInStock = false;
                $outOfStockProductIds[] = (int) $product->getKey();
            }

            $productDecimals = $this->currencyDecimals($product->currency);

            $currency ??= $product->currency;

            if ($currency !== $product->currency || $currency !== $offer->currency) {
                return null;
            }

            $decimals = $productDecimals;
            $unitPrice = (! $offer->applies_to_sale_products && $this->isAlreadyOnSale($product, $productDecimals))
                ? ($product->compare_at_price ?: $product->price)
                : $product->price;

            $originalTotalMinor += Money::toMinor($unitPrice, $decimals)
                * $requiredQuantity;
            $items[] = [
                'product_id' => (int) $product->getKey(),
                'quantity_per_set' => $comboItem->quantity,
                'total_quantity' => $requiredQuantity,
            ];
        }

        if ($requireInStock && ! $isInStock) {
            return null;
        }

        $discountMinor = $this->calculateDiscount(
            $offer,
            $originalTotalMinor,
            $sets,
            $decimals
        );

        if ($currency === null) {
            return null;
        }

        return new ComboOfferQuote(
            offer: $offer,
            sets: $sets,
            currency: $currency,
            originalTotalMinor: $originalTotalMinor,
            finalTotalMinor: max(0, $originalTotalMinor - $discountMinor),
            discountMinor: $discountMinor,
            items: $items,
            decimals: $decimals,
            isInStock: $isInStock,
            outOfStockProductIds: $outOfStockProductIds,
        );
    }

    /**
     * @param Collection<int, Product> $products
     * @return Collection<int, ProductOfferQuote>
     */
    public function quoteProducts(
        Collection $products,
        int $quantity = 1,
        ?CarbonInterface $at = null
    ): Collection {
        $products->loadMissing('categories:id');

        return $products->mapWithKeys(
            fn (Product $product): array => [
                $product->getKey() => $this->quoteProduct($product, $quantity, $at),
            ]
        );
    }

    /**
     * Each line must contain a Product instance and a positive quantity:
     * ['product' => $product, 'quantity' => 2].
     *
     * @param iterable<int, array{product: Product, quantity: int}> $lines
     * @return Collection<int, ComboOfferQuote>
     */
    public function eligibleComboQuotes(
        iterable $lines,
        ?CarbonInterface $at = null
    ): Collection {
        $at ??= now();
        $normalizedLines = $this->normalizeLines($lines);

        if ($normalizedLines->isEmpty()) {
            return collect();
        }

        return $this->activeOffers($at)
            ->filter(fn (Offer $offer): bool => $offer->kind === OfferKind::Combo)
            ->map(function (Offer $offer) use ($normalizedLines, $at): ?ComboOfferQuote {
                if ($offer->comboItems->count() < 2) {
                    return null;
                }

                $sets = PHP_INT_MAX;
                $currency = null;
                $regularPerSetMinor = 0;
                $items = [];
                $decimals = 2;

                foreach ($offer->comboItems as $comboItem) {
                    $line = $normalizedLines->get($comboItem->product_id);

                    if ($line === null) {
                        return null;
                    }

                    /** @var Product $product */
                    $product = $line['product'];

                    if (! $this->isPublishedProduct($product, $at)) {
                        return null;
                    }

                    $availableSets = intdiv($line['quantity'], $comboItem->quantity);

                    if ($product->track_inventory && ! $product->allow_backorder) {
                        $availableSets = min(
                            $availableSets,
                            intdiv(max(0, $product->stock_quantity), $comboItem->quantity)
                        );
                    }

                    if ($availableSets < 1) {
                        return null;
                    }

                    if (! $offer->applies_to_sale_products) {
                        $productDecimals = $this->currencyDecimals($product->currency);

                        if ($this->isAlreadyOnSale($product, $productDecimals)) {
                            return null;
                        }
                    }

                    $currency ??= $product->currency;

                    if ($currency !== $product->currency || $currency !== $offer->currency) {
                        return null;
                    }

                    $decimals = $this->currencyDecimals($currency);
                    $sets = min($sets, $availableSets);
                    $regularPerSetMinor += Money::toMinor($product->price, $decimals)
                        * $comboItem->quantity;
                    $items[] = [
                        'product_id' => (int) $product->getKey(),
                        'quantity_per_set' => $comboItem->quantity,
                        'total_quantity' => 0,
                    ];
                }

                if (
                    $sets === PHP_INT_MAX
                    || $sets < $offer->minimum_quantity
                    || $currency === null
                ) {
                    return null;
                }

                $originalTotalMinor = $regularPerSetMinor * $sets;
                $discountMinor = $this->calculateDiscount(
                    $offer,
                    $originalTotalMinor,
                    $sets,
                    $decimals
                );

                if ($discountMinor < 1) {
                    return null;
                }

                $items = array_map(
                    static function (array $item) use ($sets): array {
                        $item['total_quantity'] = $item['quantity_per_set'] * $sets;

                        return $item;
                    },
                    $items
                );

                return new ComboOfferQuote(
                    offer: $offer,
                    sets: $sets,
                    currency: $currency,
                    originalTotalMinor: $originalTotalMinor,
                    finalTotalMinor: $originalTotalMinor - $discountMinor,
                    discountMinor: $discountMinor,
                    items: $items,
                    decimals: $decimals,
                );
            })
            ->filter()
            ->sort(function (ComboOfferQuote $left, ComboOfferQuote $right): int {
                return [$right->discountMinor, $right->offer->priority]
                    <=> [$left->discountMinor, $left->offer->priority];
            })
            ->values();
    }

    /**
     * @param iterable<int, array{product: Product, quantity: int}> $lines
     */
    public function bestComboQuote(
        iterable $lines,
        ?CarbonInterface $at = null
    ): ?ComboOfferQuote {
        return $this->eligibleComboQuotes($lines, $at)->first();
    }

    private function activeOffers(CarbonInterface $at): Collection
    {
        $version = (int) Cache::get(
            config('offers.cache.version_key', 'catalog:offers:version'),
            1
        );
        $bucketSeconds = max(1, (int) config('offers.cache.bucket_seconds', 15));
        $bucket = intdiv($at->timestamp, $bucketSeconds);
        $key = "catalog:offers:active:{$version}:{$bucket}";

        if (isset($this->runtimeOffers[$key]) && $this->runtimeOffers[$key] instanceof Collection) {
            return $this->runtimeOffers[$key];
        }

        $offers = Offer::query()
            ->activeAt($at)
            ->with([
                'products:id',
                'categories:id',
                'comboItems.product:id,name,price,compare_at_price,currency,status,track_inventory,stock_quantity,allow_backorder',
            ])
            ->orderByDesc('priority')
            ->orderBy('id')
            ->get();

        return $this->runtimeOffers[$key] = $offers;
    }

    private function offerMatchesProduct(Offer $offer, Product $product): bool
    {
        // 1. Publisher offer match
        if ($offer->kind === OfferKind::Publisher) {
            if ($offer->publisher_id === null || (int) $product->publisher_id !== (int) $offer->publisher_id) {
                return false;
            }
            // Must be in stock
            if ($product->track_inventory && (int) $product->stock_quantity <= 0 && ! $product->allow_backorder) {
                return false;
            }
            return true;
        }

        // 2. Special discount match
        $directMatch = $offer->products->contains('id', $product->getKey());

        if ($directMatch) {
            return true;
        }

        if ($offer->categories->isEmpty() || $product->categories->isEmpty()) {
            return false;
        }

        return $offer->categories
            ->pluck('id')
            ->intersect($product->categories->pluck('id'))
            ->isNotEmpty();
    }

    private function calculateDiscount(
        Offer $offer,
        int $subtotalMinor,
        int $applications,
        int $decimals
    ): int {
        if ($subtotalMinor < 1) {
            return 0;
        }

        if (
            $offer->minimum_subtotal !== null
            && $subtotalMinor < Money::toMinor($offer->minimum_subtotal, $decimals)
        ) {
            return 0;
        }

        $discountMinor = match ($offer->discount_method) {
            DiscountMethod::Percentage => Money::percentageDiscount(
                $subtotalMinor,
                $offer->discount_value
            ),
            DiscountMethod::FixedAmount => Money::toMinor(
                $offer->discount_value,
                $decimals
            ) * $applications,
            DiscountMethod::FixedPrice => max(
                0,
                $subtotalMinor - (
                    Money::toMinor($offer->discount_value, $decimals) * $applications
                )
            ),
        };

        if ($offer->maximum_discount !== null) {
            $discountMinor = min(
                $discountMinor,
                Money::toMinor($offer->maximum_discount, $decimals)
            );
        }

        return min($subtotalMinor, max(0, $discountMinor));
    }

    private function isPublishedProduct(
        Product $product,
        CarbonInterface $at
    ): bool {
        $statusActive = $product->status === null
            || $product->status === ProductStatus::Active
            || $product->status === ProductStatus::Active->value;

        return $statusActive
            && ($product->published_at === null || $product->published_at->lessThanOrEqualTo($at));
    }

    private function isAlreadyOnSale(Product $product, int $decimals): bool
    {
        if ($product->compare_at_price === null) {
            return false;
        }

        return Money::toMinor($product->compare_at_price, $decimals)
            > Money::toMinor($product->price, $decimals);
    }

    private function currencyDecimals(string $currency): int
    {
        return (int) config("offers.currency_decimals.{$currency}", 2);
    }

    /**
     * @param iterable<int, array{product: Product, quantity: int}> $lines
     * @return Collection<int, array{product: Product, quantity: int}>
     */
    private function normalizeLines(iterable $lines): Collection
    {
        return collect($lines)
            ->map(function (array $line): array {
                if (! isset($line['product']) || ! $line['product'] instanceof Product) {
                    throw new InvalidArgumentException(
                        'Every offer line must contain a Product instance.'
                    );
                }

                $quantity = (int) ($line['quantity'] ?? 0);

                if ($quantity < 1) {
                    throw new InvalidArgumentException(
                        'Every offer line quantity must be at least one.'
                    );
                }

                return [
                    'product' => $line['product'],
                    'quantity' => $quantity,
                ];
            })
            ->groupBy(fn (array $line): int => (int) $line['product']->getKey())
            ->map(fn (Collection $group): array => [
                'product' => $group->first()['product'],
                'quantity' => $group->sum('quantity'),
            ]);
    }
}

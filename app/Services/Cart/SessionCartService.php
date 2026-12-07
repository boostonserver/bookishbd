<?php

declare(strict_types=1);

namespace App\Services\Cart;

use App\Enums\OfferKind;
use App\Models\Offer;
use App\Models\Product;
use App\Services\Offer\OfferPricingService;
use App\Services\PreOrder\PreOrderService;
use App\Support\Money;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Validation\ValidationException;

final class SessionCartService
{
    public const SESSION_KEY = 'cart.items';
    public const COMBO_SESSION_KEY = 'cart.combos';
    public const MAX_QUANTITY_PER_ITEM = 20;
    public const MAX_COMBO_SETS = 10;

    public function __construct(
        private readonly PreOrderService $preOrders,
        private readonly OfferPricingService $offerPricing,
    ) {
    }

    /** @param array<int|string,mixed> $items @return array<int,int> */
    public function normalize(array $items): array
    {
        $normalized = [];
        foreach ($items as $productId => $quantity) {
            if (! is_numeric($productId) || ! is_numeric($quantity)) {
                continue;
            }
            $id = (int) $productId;
            $amount = (int) $quantity;
            if ($id > 0 && $amount > 0) {
                $normalized[$id] = min($amount, $this->maxQuantityPerItem());
            }
        }
        return $normalized;
    }

    /** @param array<int|string,mixed> $items @return array<int,int> */
    public function normalizeCombos(array $items): array
    {
        $normalized = [];
        foreach ($items as $offerId => $sets) {
            if (! is_numeric($offerId) || ! is_numeric($sets)) {
                continue;
            }
            $id = (int) $offerId;
            $amount = (int) $sets;
            if ($id > 0 && $amount > 0) {
                $normalized[$id] = min($amount, $this->maxComboSets());
            }
        }
        return $normalized;
    }

    public function findPublishedProduct(int|string $key): Product
    {
        $value = trim((string) $key);
        $product = Product::query()
            ->published()
            ->where(function (Builder $query) use ($value): void {
                ctype_digit($value)
                    ? $query->whereKey((int) $value)
                    : $query->where('public_id', $value);
            })
            ->with('preOrderConfiguration')
            ->first();

        if (! $product) {
            throw ValidationException::withMessages([
                'product_id' => ['পণ্যটি বর্তমানে পাওয়া যাচ্ছে না।'],
            ]);
        }
        return $product;
    }

    public function findActiveCombo(int|string $key): Offer
    {
        $value = trim((string) $key);
        $offer = Offer::query()
            ->activeAt()
            ->where('kind', OfferKind::Combo->value)
            ->where(function (Builder $query) use ($value): void {
                ctype_digit($value)
                    ? $query->whereKey((int) $value)
                    : $query->where('public_id', $value)->orWhere('slug', $value);
            })
            ->with(['comboItems.product.primaryImage', 'comboItems.product.categories:id,name,slug'])
            ->first();

        if (! $offer) {
            throw ValidationException::withMessages([
                'offer_id' => ['কম্বো অফারটি বর্তমানে পাওয়া যাচ্ছে না।'],
            ]);
        }
        return $offer;
    }

    /** @param array<int|string,mixed> $items @return array<int,int> */
    public function add(array $items, Product $product, int $quantity, ?int $customerId = null): array
    {
        $items = $this->normalize($items);
        $next = ($items[$product->id] ?? 0) + $quantity;
        $this->assertPurchasableQuantity($product, $next, $customerId);
        $items[$product->id] = $next;
        return $items;
    }

    /** @param array<int|string,mixed> $items @return array<int,int> */
    public function update(array $items, Product $product, int $quantity, ?int $customerId = null): array
    {
        $items = $this->normalize($items);
        if (! array_key_exists($product->id, $items)) {
            throw ValidationException::withMessages(['product_id' => ['পণ্যটি আপনার কার্টে নেই।']]);
        }
        $this->assertPurchasableQuantity($product, $quantity, $customerId);
        $items[$product->id] = $quantity;
        return $items;
    }

    /** @param array<int|string,mixed> $items @return array<int,int> */
    public function remove(array $items, int $productId): array
    {
        $items = $this->normalize($items);
        unset($items[$productId]);
        return $items;
    }

    /** @param array<int|string,mixed> $combos @return array<int,int> */
    public function addCombo(array $combos, Offer $offer, int $sets): array
    {
        $combos = $this->normalizeCombos($combos);
        $next = ($combos[$offer->id] ?? 0) + $sets;
        $this->assertComboPurchasable($offer, $next);
        $combos[$offer->id] = $next;
        return $combos;
    }

    /** @param array<int|string,mixed> $combos @return array<int,int> */
    public function updateCombo(array $combos, Offer $offer, int $sets): array
    {
        $combos = $this->normalizeCombos($combos);
        if (! array_key_exists($offer->id, $combos)) {
            throw ValidationException::withMessages(['offer_id' => ['কম্বোটি আপনার কার্টে নেই।']]);
        }
        $this->assertComboPurchasable($offer, $sets);
        $combos[$offer->id] = $sets;
        return $combos;
    }

    /** @param array<int|string,mixed> $combos @return array<int,int> */
    public function removeCombo(array $combos, int $offerId): array
    {
        $combos = $this->normalizeCombos($combos);
        unset($combos[$offerId]);
        return $combos;
    }

    /**
     * @param array<int|string,mixed> $items
     * @param array<int|string,mixed> $combos
     * @return array{session_items:array<int,int>,session_combos:array<int,int>,data:array<string,mixed>}
     */
    public function snapshot(array $items, array $combos = [], ?int $customerId = null): array
    {
        $items = $this->normalize($items);
        $combos = $this->normalizeCombos($combos);
        $orderCurrency = (string) config('orders.currency', 'BDT');

        $products = Product::query()
            ->published()
            ->select([
                'id','public_id','name','slug','sku','type','status','currency','price','compare_at_price',
                'track_inventory','stock_quantity','allow_backorder','published_at',
            ])
            ->with([
                'primaryImage:id,product_id,disk,path,alt_text,is_primary,sort_order',
                'categories' => fn ($query) => $query->where('is_active', true)->select('categories.id','categories.name','categories.slug'),
                'preOrderConfiguration',
            ])
            ->whereIn('id', array_keys($items))
            ->get()->keyBy('id');

        $resolved = [];
        $cleanItems = [];
        $cleanCombos = [];
        $subtotalMinor = 0;
        $compareSubtotalMinor = 0;
        $hasErrors = false;
        $removedCount = 0;
        $count = 0;
        $containsPreorder = false;
        $containsCombo = false;

        foreach ($items as $productId => $quantity) {
            $product = $products->get($productId);
            if (! $product) {
                $removedCount++;
                continue;
            }

            $isPreOrder = $this->preOrders->isPreOrder($product);
            $maximum = $isPreOrder
                ? $this->preOrders->maximumPurchasable($product, $customerId)
                : $this->maximumFor($product);
            $available = $product->currency === $orderCurrency && $maximum > 0 && $quantity <= $maximum;
            $quote = $isPreOrder ? null : $this->offerPricing->quoteProduct($product, $quantity);
            $currencyDecimals = (int) config("offers.currency_decimals.{$product->currency}", 0);
            $effectiveUnitPriceMinor = $quote?->hasDiscount()
                ? intdiv($quote->finalTotalMinor, max(1, $quantity))
                : Money::toMinor($product->price, $currencyDecimals);
            $lineTotalMinor = $quote?->finalTotalMinor ?? ($effectiveUnitPriceMinor * $quantity);
            $compareMinor = $quote?->hasDiscount()
                ? $quote->originalTotalMinor
                : (max($effectiveUnitPriceMinor, $product->compare_at_price !== null ? Money::toMinor($product->compare_at_price, $currencyDecimals) : $effectiveUnitPriceMinor) * $quantity);

            $offerBadge = null;
            if ($quote?->hasDiscount() && $quote->offer !== null) {
                $offerBadge = $quote->offer->badge_text ?: match ($quote->offer->discount_method?->value ?? $quote->offer->discount_method) {
                    'percentage' => ((float)$quote->offer->discount_value == (int)$quote->offer->discount_value ? (int)$quote->offer->discount_value : number_format((float)$quote->offer->discount_value, 1)) . '% ছাড়',
                    'fixed_amount' => '৳' . number_format((float)$quote->offer->discount_value, 0) . ' ছাড়',
                    default => $quote->offer->name ?? 'অফার',
                };
            }

            if (! $available) $hasErrors = true;
            $cleanItems[$productId] = $quantity;
            $subtotalMinor += $lineTotalMinor;
            $compareSubtotalMinor += $compareMinor;
            $count += $quantity;
            $containsPreorder = $containsPreorder || $isPreOrder;

            $resolved[] = [
                'key' => 'product:'.$product->id,
                'kind' => $isPreOrder ? 'preorder' : 'regular',
                'id' => (int) $product->id,
                'name' => (string) $product->name,
                'slug' => (string) $product->slug,
                'sku' => (string) $product->sku,
                'url' => route('products.show', $product),
                'image_url' => $product->primaryImage?->url ?? asset('images/fallback-book.webp'),
                'image_alt' => $product->primaryImage?->alt_text ?: $product->name,
                'category' => $product->categories->first()?->name,
                'currency' => (string) $product->currency,
                'quantity' => $quantity,
                'max_quantity' => $maximum,
                'unit_price' => Money::fromMinor($effectiveUnitPriceMinor, $currencyDecimals),
                'compare_at_price' => $compareMinor > $lineTotalMinor ? Money::fromMinor(intdiv($compareMinor, max(1, $quantity)), $currencyDecimals) : null,
                'line_total' => Money::fromMinor($lineTotalMinor, $currencyDecimals),
                'is_available' => $available,
                'badge' => $isPreOrder ? 'প্রি-অর্ডার' : $offerBadge,
                'expected_release_at' => $isPreOrder ? $product->preOrderConfiguration?->expected_release_at?->toDateString() : null,
                'availability_message' => $available ? null : ($isPreOrder ? 'প্রি-অর্ডার সীমা বা সময়সীমা শেষ হয়েছে।' : 'পণ্যটির প্রয়োজনীয় স্টক পাওয়া যাচ্ছে না।'),
            ];
        }

        $offers = Offer::query()
            ->activeAt()
            ->where('kind', OfferKind::Combo->value)
            ->whereIn('id', array_keys($combos))
            ->with(['comboItems.product.primaryImage', 'comboItems.product.categories:id,name,slug'])
            ->get()->keyBy('id');

        foreach ($combos as $offerId => $sets) {
            $offer = $offers->get($offerId);
            if (! $offer) {
                $removedCount++;
                continue;
            }
            $quote = $this->offerPricing->quoteComboOffer($offer, $sets);
            if ($quote === null) {
                $hasErrors = true;
                continue;
            }
            $firstProduct = $offer->comboItems->first()?->product;
            $cleanCombos[$offerId] = $sets;
            $subtotalMinor += $quote->finalTotalMinor;
            $compareSubtotalMinor += $quote->originalTotalMinor;
            $count += $sets;
            $containsCombo = true;

            $resolved[] = [
                'key' => 'combo:'.$offer->id,
                'kind' => 'combo',
                'id' => (int) $offer->id,
                'name' => (string) $offer->name,
                'slug' => (string) $offer->slug,
                'sku' => 'COMBO-'.$offer->id,
                'url' => route('offers.show', $offer),
                'image_url' => $firstProduct?->primaryImage?->url ?? asset('images/fallback-book.webp'),
                'image_alt' => $offer->name,
                'category' => 'কম্বো অফার',
                'currency' => (string) $offer->currency,
                'quantity' => $sets,
                'max_quantity' => $this->maxComboSets(),
                'unit_price' => Money::fromMinor(intdiv($quote->finalTotalMinor, max(1, $sets)), $quote->decimals),
                'compare_at_price' => Money::fromMinor(intdiv($quote->originalTotalMinor, max(1, $sets)), $quote->decimals),
                'line_total' => Money::fromMinor($quote->finalTotalMinor, $quote->decimals),
                'is_available' => true,
                'badge' => $offer->badge_text ?: 'কম্বো অফার',
                'expected_release_at' => null,
                'availability_message' => null,
            ];
        }

        $orderDecimals = (int) config("offers.currency_decimals.{$orderCurrency}", 0);

        return [
            'session_items' => $cleanItems,
            'session_combos' => $cleanCombos,
            'data' => [
                'items' => $resolved,
                'count' => $count,
                'distinct_count' => count($resolved),
                'currency' => $orderCurrency,
                'subtotal' => Money::fromMinor($subtotalMinor, $orderDecimals),
                'compare_subtotal' => Money::fromMinor($compareSubtotalMinor, $orderDecimals),
                'savings' => Money::fromMinor(max(0, $compareSubtotalMinor - $subtotalMinor), $orderDecimals),
                'is_empty' => $resolved === [],
                'has_errors' => $hasErrors,
                'can_checkout' => $resolved !== [] && ! $hasErrors,
                'contains_preorder' => $containsPreorder,
                'contains_combo' => $containsCombo,
                'removed_count' => $removedCount,
            ],
        ];
    }

    private function assertPurchasableQuantity(Product $product, int $quantity, ?int $customerId): void
    {
        $limit = $this->maxQuantityPerItem();

        if ($quantity > $limit) {
            throw ValidationException::withMessages(['quantity' => ["একটি পণ্যের সর্বোচ্চ {$limit}টি কার্টে রাখা যাবে।"]]);
        }

        if ($this->preOrders->isPreOrder($product)) {
            try {
                $this->preOrders->assertPurchasable($product, $quantity, $customerId);
            } catch (\App\Exceptions\CheckoutException $e) {
                throw ValidationException::withMessages(['quantity' => [$e->getMessage()]]);
            }
        } else {
            if (! $product->is_in_stock) {
                throw ValidationException::withMessages(['quantity' => ['পণ্যটি বর্তমানে স্টকে নেই।']]);
            }
            $maximum = $this->maximumFor($product);
            if ($quantity > $maximum) {
                throw ValidationException::withMessages(['quantity' => ["বর্তমানে সর্বোচ্চ {$maximum}টি পণ্য পাওয়া যাচ্ছে।"]]);
            }
        }

        if ((string) $product->currency !== (string) config('orders.currency', 'BDT')) {
            throw ValidationException::withMessages(['product_id' => ['এই পণ্যের মুদ্রা checkout-এর সঙ্গে সামঞ্জস্যপূর্ণ নয়।']]);
        }
    }

    private function assertComboPurchasable(Offer $offer, int $sets): void
    {
        if ($sets < 1 || $sets > $this->maxComboSets() || $this->offerPricing->quoteComboOffer($offer, $sets) === null) {
            throw ValidationException::withMessages(['quantity' => ['কম্বোটির চাওয়া পরিমাণ বর্তমানে পাওয়া যাচ্ছে না।']]);
        }
    }

    private function maxQuantityPerItem(): int
    {
        return max(1, (int) config('orders.checkout.max_quantity_per_item', self::MAX_QUANTITY_PER_ITEM));
    }

    private function maxComboSets(): int
    {
        return max(1, (int) config('orders.checkout.max_combo_sets', self::MAX_COMBO_SETS));
    }

    private function maximumFor(Product $product): int
    {
        $limit = $this->maxQuantityPerItem();

        if (! $product->track_inventory || $product->allow_backorder) {
            return $limit;
        }

        return max(0, min($limit, (int) $product->stock_quantity));
    }
}

<?php

declare(strict_types=1);

namespace App\Services\Orders;

use App\Enums\CouponType;
use App\Enums\OrderLineType;
use App\Enums\PaymentMethod;
use App\Exceptions\CheckoutException;
use App\Models\Offer;
use App\Models\Product;
use App\Services\Coupon\CouponService;
use App\Services\Offer\OfferPricingService;
use App\Services\Payment\PaymentGatewayService;
use App\Services\PreOrder\PreOrderService;
use App\Support\Money;
use Illuminate\Support\Collection;

final class OrderPricingService
{
    public function __construct(
        private readonly DeliveryRateService $deliveryRates,
        private readonly OfferPricingService $offerPricing,
        private readonly PreOrderService $preOrders,
        private readonly CouponService $couponService,
    ) {
    }

    /**
     * @param Collection<int,Product> $products keyed by product id
     * @param array<int,int> $productQuantities keyed by product id
     * @param Collection<int,Offer> $comboOffers keyed by offer id
     * @param array<int,int> $comboQuantities keyed by offer id
     * @return array<string,mixed>
     */
    public function calculate(
        Collection $products,
        array $productQuantities,
        Collection $comboOffers,
        array $comboQuantities,
        string $district,
        ?string $couponCode,
        PaymentMethod $paymentMethod,
        string $shippingMethod = 'home_delivery',
        ?string $address = null,
        int $walletBalanceMinor = 0,
        bool $useWallet = false,
        ?int $customerId = null,
        ?string $customerEmail = null,
        ?string $customerPhone = null,
        string $preOrderPaymentOption = 'full',
    ): array {
        $subtotal = 0;
        $offerDiscount = 0;
        $itemCount = 0;
        $lines = [];
        $regularCouponBase = 0;
        $regularKeys = [];
        $preorderShipping = 0;
        $preorderAdvance = 0;
        $regularAndComboPayable = 0;
        $containsPreorder = false;
        $containsCombo = false;
        $appliedOffers = [];
        $appliedOfferModels = [];
        $regularSubtotalMinor = 0;
        $comboSubtotalMinor = 0;
        $preorderSubtotalMinor = 0;
        $saleProductsSubtotalMinor = 0;
        $saleProductIds = [];
        $allCategoryIds = [];

        foreach ($productQuantities as $productId => $quantity) {
            /** @var Product|null $product */
            $product = $products->get($productId);

            if ($product === null) {
                continue;
            }

            $isPreOrder = $this->preOrders->isPreOrder($product);
            $key = 'product:'.$productId;
            $unitPriceMinor = Money::toMinor($product->price);
            $offerId = null;
            $isOnSale = false;

            if (! $isPreOrder) {
                $offerQuote = $this->offerPricing->quoteProduct($product, $quantity);
                if ($offerQuote->offer !== null) {
                    $offerId = $offerQuote->offer->getKey();
                    $appliedOfferModels[$offerQuote->offer->id] = $offerQuote->offer;
                    $lineTotal = $offerQuote->finalTotalMinor;
                    $isOnSale = true;
                } else {
                    $lineTotal = $unitPriceMinor * $quantity;
                    $isOnSale = ($product->compare_at_price !== null && (float) $product->compare_at_price > (float) $product->price);
                }
            } else {
                $lineTotal = $unitPriceMinor * $quantity;
            }

            if ($isOnSale) {
                $saleProductIds[] = (int) $productId;
                $saleProductsSubtotalMinor += $lineTotal;
            }

            $productCats = $product->relationLoaded('categories')
                ? $product->categories->pluck('id')->all()
                : $product->categories()->pluck('categories.id')->all();
            $allCategoryIds = array_merge($allCategoryIds, $productCats);

            $type = $isPreOrder ? OrderLineType::PreOrder : OrderLineType::Regular;

            $lines[$key] = [
                'key' => $key,
                'kind' => $type->value,
                'product_id' => (int) $productId,
                'offer_id' => $offerId,
                'quantity' => $quantity,
                'unit_price' => intdiv($lineTotal, max(1, $quantity)),
                'original_total' => $lineTotal,
                'offer_discount' => 0,
                'coupon_discount' => 0,
                'discount_total' => 0,
                'tax_total' => 0,
                'line_total' => $lineTotal,
                'required_payment_amount' => 0,
                'balance_due' => 0,
                'is_sale' => $isOnSale,
                'categories' => $productCats,
            ];

            $subtotal += $lineTotal;
            $itemCount += $quantity;

            if ($isPreOrder) {
                $containsPreorder = true;
                $preorderSubtotalMinor += $lineTotal;
                $preorderAdvance += (int) $this->preOrders->advanceAmountForProduct($product, $quantity);
                $preorderShipping += (int) $this->preOrders->requiredDeliveryChargeForProduct($product, $quantity);
                $lines[$key]['required_payment_amount'] = (int) $this->preOrders->advanceAmountForProduct($product, $quantity);
                $lines[$key]['balance_due'] = max(0, $lineTotal - $lines[$key]['required_payment_amount']);
            } else {
                $regularSubtotalMinor += $lineTotal;
                $regularAndComboPayable += $lineTotal;
                $regularCouponBase += $lineTotal;
                $regularKeys[] = $key;
            }
        }

        foreach ($comboQuantities as $offerId => $sets) {
            /** @var Offer|null $offer */
            $offer = $comboOffers->get($offerId);

            if ($offer === null || $sets < 1) {
                continue;
            }

            $appliedOfferModels[$offer->id] = $offer;
            $quote = $this->offerPricing->quoteComboOffer($offer, $sets);

            if ($quote === null) {
                throw new CheckoutException("{$offer->name} combo is no longer available.", [
                    'items' => ["{$offer->name} combo price or stock changed. Refresh your cart."],
                ]);
            }

            $key = 'combo:'.$offerId;
            $containsCombo = true;

            $lines[$key] = [
                'key' => $key,
                'kind' => OrderLineType::Combo->value,
                'product_id' => null,
                'offer_id' => (int) $offerId,
                'quantity' => $sets,
                'unit_price' => intdiv($quote->originalTotalMinor, max(1, $sets)),
                'original_total' => $quote->originalTotalMinor,
                'offer_discount' => $quote->discountMinor,
                'coupon_discount' => 0,
                'discount_total' => $quote->discountMinor,
                'tax_total' => 0,
                'line_total' => $quote->finalTotalMinor,
                'required_payment_amount' => 0,
                'balance_due' => 0,
                'combo_items' => $quote->items,
            ];

            $isPreOrderCombo = false;
            foreach ($offer->comboItems as $ci) {
                $p = $products->get($ci->product_id);
                if ($p && $this->preOrders->isPreOrder($p)) {
                    $isPreOrderCombo = true;
                    break;
                }
            }

            if ($isPreOrderCombo) {
                $containsPreorder = true;
                $comboAdvance = $quote->finalTotalMinor;
                $preorderAdvance += $comboAdvance;
                $lines[$key]['required_payment_amount'] = $comboAdvance;
                $lines[$key]['balance_due'] = 0;
            } else {
                $regularAndComboPayable += $quote->finalTotalMinor;
                $lines[$key]['required_payment_amount'] = 0;
                $lines[$key]['balance_due'] = $quote->finalTotalMinor;
            }

            $subtotal += $quote->originalTotalMinor;
            $offerDiscount += $quote->discountMinor;
            $itemCount += $sets;
            $appliedOffers[$offerId] = ($appliedOffers[$offerId] ?? 0) + $quote->discountMinor;
        }

        $baseDelivery = $this->deliveryRates->quote(
            district: $district,
            eligibleSubtotalMinor: max(0, $subtotal - $offerDiscount),
            products: $products,
            quantities: $productQuantities,
            appliedOffers: array_values($appliedOfferModels),
            shippingMethod: $shippingMethod,
            address: $address
        );

        $baseShipping = (int) $baseDelivery['charge'];
        $shipping = $baseShipping + $preorderShipping;

        [$normalizedCoupon, $couponDiscount, $couponEligibleSubtotal, $couponExcludedPreorder, $couponExcludedCombo] = $this->resolveCoupon(
            couponCode: $couponCode,
            lines: $lines,
            products: $products,
            subtotal: $subtotal,
            regularSubtotal: $regularSubtotalMinor,
            comboSubtotal: $comboSubtotalMinor,
            preorderSubtotal: $preorderSubtotalMinor,
            saleSubtotal: $saleProductsSubtotalMinor,
            baseShipping: $baseShipping,
            shipping: $shipping,
            customerId: $customerId,
            customerEmail: $customerEmail,
            customerPhone: $customerPhone,
            productQuantities: $productQuantities,
            allCategoryIds: array_values(array_unique($allCategoryIds)),
            saleProductIds: array_values(array_unique($saleProductIds)),
        );

        // Coupon reduces the amount payable for regular and combo products.
        $regularAndComboPayable = max(0, $regularAndComboPayable - $couponDiscount);

        $discount = $offerDiscount + $couponDiscount;
        $tax = 0;
        $grandTotal = max(0, $subtotal - $discount + $shipping + $tax);

        $walletDeduction = ($useWallet && $walletBalanceMinor > 0)
            ? min($walletBalanceMinor, $grandTotal)
            : 0;

        $isSundarban = $shippingMethod === 'courier_sundarban';
        $allowPreOrderAdvanceOnline = app(PaymentGatewayService::class)->allowPreOrderAdvanceOnline();

        $payPreOrderAdvanceOnlyViaOnline = $containsPreorder
            && $paymentMethod !== PaymentMethod::CashOnDelivery
            && ! $isSundarban
            && $allowPreOrderAdvanceOnline
            && $preOrderPaymentOption === 'advance';

        if ($paymentMethod === PaymentMethod::CashOnDelivery && ! $isSundarban) {
            $baseAdvance = $preorderAdvance + $preorderShipping;
            $requiredOnlineAdvance = max(0, $baseAdvance - $walletDeduction);
            $amountDueNow = $requiredOnlineAdvance;
            $remainingPayable = max(0, $grandTotal - $walletDeduction);
            $balanceDue = max(0, $remainingPayable - $amountDueNow);
            $effectivePreOrderOption = $baseAdvance > 0 ? 'advance' : 'full';
        } elseif ($payPreOrderAdvanceOnlyViaOnline) {
            $baseAdvance = $preorderAdvance + $preorderShipping;
            if ($baseAdvance > 0) {
                $requiredOnlineAdvance = max(0, $baseAdvance - $walletDeduction);
                $amountDueNow = $requiredOnlineAdvance;
                $remainingPayable = max(0, $grandTotal - $walletDeduction);
                $balanceDue = max(0, $remainingPayable - $amountDueNow);
                $effectivePreOrderOption = 'advance';
            } else {
                $requiredOnlineAdvance = max(0, $grandTotal - $walletDeduction);
                $amountDueNow = $requiredOnlineAdvance;
                $balanceDue = 0;
                $effectivePreOrderOption = 'full';
            }
        } else {
            $requiredOnlineAdvance = max(0, $grandTotal - $walletDeduction);
            $amountDueNow = $requiredOnlineAdvance;
            $balanceDue = 0;
            $effectivePreOrderOption = 'full';
        }

        $isFullyPaidByWallet = ($walletDeduction > 0 && $walletDeduction >= $grandTotal);
        $requiresOnlinePayment = ! $isFullyPaidByWallet && (
            $paymentMethod === PaymentMethod::CashOnDelivery
            && ($requiredOnlineAdvance > 0 || $isSundarban)
        );

        return [
            'subtotal' => $subtotal,
            'discount' => $discount,
            'offer_discount' => $offerDiscount,
            'coupon_discount' => $couponDiscount,
            'shipping' => $shipping,
            'regular_shipping' => $baseShipping,
            'preorder_shipping' => $preorderShipping,
            'shipping_rate_id' => $baseDelivery['id'],
            'shipping_rate_name' => $baseDelivery['name'],
            'tax' => $tax,
            'grand_total' => $grandTotal,
            'wallet_deduction' => $walletDeduction,
            'is_fully_paid_by_wallet' => $isFullyPaidByWallet,
            'amount_due_now' => $amountDueNow,
            'balance_due' => $balanceDue,
            'required_online_advance' => $requiredOnlineAdvance,
            'item_count' => $itemCount,
            'coupon_code' => $normalizedCoupon,
            'coupon_eligible_subtotal' => $couponEligibleSubtotal,
            'coupon_excluded_preorder' => $couponExcludedPreorder,
            'coupon_excluded_combo' => $couponExcludedCombo,
            'contains_preorder' => $containsPreorder,
            'contains_combo' => $containsCombo,
            'order_kind' => $this->orderKind($lines),
            'requires_online_payment' => $requiresOnlinePayment,
            'effective_pre_order_payment_option' => $effectivePreOrderOption,
            'lines' => $lines,
            'applied_offers' => $appliedOffers,
        ];
    }

    /** @param array<string,array<string,mixed>> $lines @param list<string> $keys */
    private function allocateCoupon(array &$lines, array $keys, int $discount, int $eligibleSubtotal): void
    {
        if ($discount <= 0 || $eligibleSubtotal <= 0 || $keys === []) {
            return;
        }

        $remaining = $discount;
        $lastKey = end($keys);

        foreach ($keys as $key) {
            $base = (int) $lines[$key]['line_total'];
            $allocated = $key === $lastKey
                ? $remaining
                : intdiv($discount * $base, $eligibleSubtotal);
            $allocated = min($allocated, $base, $remaining);

            $lines[$key]['coupon_discount'] = $allocated;
            $lines[$key]['discount_total'] += $allocated;
            $lines[$key]['line_total'] -= $allocated;
            $remaining -= $allocated;
        }
    }

    /**
     * @param array<string,array<string,mixed>> $lines
     * @param Collection<int,Product> $products
     * @param array<int,int> $productQuantities
     * @param array<int> $allCategoryIds
     * @param array<int> $saleProductIds
     * @return array{0:?string,1:int,2:int,3:bool,4:bool}
     */
    private function resolveCoupon(
        ?string $couponCode,
        array &$lines,
        Collection $products,
        int $subtotal,
        int $regularSubtotal,
        int $comboSubtotal,
        int $preorderSubtotal,
        int $saleSubtotal,
        int $baseShipping,
        int $shipping,
        ?int $customerId,
        ?string $customerEmail,
        ?string $customerPhone,
        array $productQuantities,
        array $allCategoryIds,
        array $saleProductIds,
    ): array {
        if ($couponCode === null || trim($couponCode) === '') {
            return [null, 0, 0, false, false];
        }

        $coupon = $this->couponService->findByCode($couponCode);
        if (! $coupon) {
            throw new CheckoutException('Invalid or inactive coupon code.', [
                'coupon_code' => ['কুপন কোডটি সঠিক নয় অথবা বর্তমানে সক্রিয় নেই।'],
            ]);
        }

        $eligibleKeys = [];
        $eligibleSubtotal = 0;

        foreach ($lines as $key => $line) {
            $kind = $line['kind'];

            if ($kind === OrderLineType::PreOrder->value && ! $coupon->allow_on_preorders) {
                continue;
            }

            if ($kind === OrderLineType::Combo->value && ! $coupon->allow_on_combos) {
                continue;
            }

            if ($kind === OrderLineType::Regular->value && $coupon->exclude_sale_items && ($line['is_sale'] ?? false)) {
                continue;
            }

            // Target check
            if ($coupon->target_type === 'product') {
                $allowedIds = array_map('intval', (array) ($coupon->target_ids ?? []));
                if (! isset($line['product_id']) || ! in_array((int) $line['product_id'], $allowedIds, true)) {
                    continue;
                }
            }

            if ($coupon->target_type === 'category') {
                $allowedCatIds = array_map('intval', (array) ($coupon->target_ids ?? []));
                $lineCats = (array) ($line['categories'] ?? []);
                if (empty(array_intersect($allowedCatIds, $lineCats))) {
                    continue;
                }
            }

            $eligibleKeys[] = $key;
            $eligibleSubtotal += (int) $line['line_total'];
        }

        $context = [
            'subtotal_minor' => $subtotal,
            'regular_subtotal_minor' => $regularSubtotal,
            'combo_subtotal_minor' => $comboSubtotal,
            'preorder_subtotal_minor' => $preorderSubtotal,
            'sale_products_subtotal_minor' => $saleSubtotal,
            'eligible_subtotal_minor' => $eligibleSubtotal,
            'shipping_minor' => $shipping,
            'customer_id' => $customerId,
            'email' => $customerEmail,
            'phone' => $customerPhone,
            'product_ids' => array_keys($productQuantities),
            'category_ids' => $allCategoryIds,
            'sale_product_ids' => $saleProductIds,
        ];

        $result = $this->couponService->validateAndCalculate($couponCode, $context);
        $discountMinor = $result['discount_minor'];

        if ($coupon->type === CouponType::FreeShipping) {
            $discountMinor = min($shipping, $baseShipping);
        } else {
            $this->allocateCoupon($lines, $eligibleKeys, $discountMinor, $eligibleSubtotal);
        }

        $excludedPreorder = ($preorderSubtotal > 0 && ! $coupon->allow_on_preorders);
        $excludedCombo = ($comboSubtotal > 0 && ! $coupon->allow_on_combos);

        return [$result['code'], $discountMinor, $eligibleSubtotal, $excludedPreorder, $excludedCombo];
    }

    /** @param array<string,array<string,mixed>> $lines */
    private function orderKind(array $lines): string
    {
        $kinds = collect($lines)->pluck('kind')->unique()->values();

        return $kinds->count() === 1
            ? (string) $kinds->first()
            : 'mixed';
    }
}

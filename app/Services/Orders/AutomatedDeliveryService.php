<?php

declare(strict_types=1);

namespace App\Services\Orders;

use App\Models\DeliveryZoneRule;
use App\Models\Offer;
use App\Models\Product;
use App\Support\Money;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

final class AutomatedDeliveryService
{
    public const DEFAULT_WEIGHT_GRAMS = 1000;

    /**
     * Calculate delivery quote based on zone, weight, and offer overrides.
     *
     * @param string $district
     * @param string|null $address
     * @param Collection<int, Product>|array $products
     * @param array<int, int> $quantities
     * @param Collection<int, Offer>|array $appliedOffers
     * @param string $shippingMethod 'home_delivery' or 'courier_sundarban'
     * @return array<string, mixed>
     */
    public function getActiveMode(): string
    {
        $setting = \App\Models\Setting::query()->where('key', 'delivery_calculation_mode')->first();
        return $setting?->value ?? 'custom';
    }

    public function calculate(
        string $district,
        ?string $address = null,
        Collection|array $products = [],
        array $quantities = [],
        Collection|array $appliedOffers = [],
        string $shippingMethod = 'home_delivery'
    ): array {
        $activeMode = $this->getActiveMode();
        $zoneCode = $this->resolveZone($district, $address);

        // 1. Check Offer Priority: If any applied offer has zone-wise or custom delivery charge (1st Priority for BOTH modes)
        foreach ($appliedOffers as $offer) {
            if ($offer instanceof Offer) {
                $offerZoneCharge = $offer->getDeliveryChargeForZone($zoneCode, $shippingMethod);
                if ($offerZoneCharge !== null) {
                    $chargeMinor = Money::toMinor($offerZoneCharge);
                    return [
                        'zone_code' => $zoneCode,
                        'zone_name' => $offer->name . ' (অফার স্পেশাল ডেলিভারি)',
                        'shipping_method' => $shippingMethod,
                        'method_name' => (float) $offerZoneCharge == 0 ? 'ফ্রি ডেলিভারি (অফার)' : 'স্পেশাল অফার ডেলিভারি চার্জ',
                        'total_weight_grams' => 0,
                        'total_weight_kg' => 0,
                        'base_charge' => $chargeMinor,
                        'additional_charge' => 0,
                        'charge' => $chargeMinor,
                        'charge_formatted' => Money::fromMinor($chargeMinor),
                        'is_offer_override' => true,
                        'offer_id' => $offer->id,
                        'calculation_mode' => $activeMode,
                    ];
                }
            }
        }

        // 2. Standard Zone Rule
        $rule = $this->getRule($zoneCode, $shippingMethod);

        if (!$rule) {
            $rule = $this->getRule('outside_dhaka', $shippingMethod)
                ?? $this->getRule('outside_dhaka', 'home_delivery');
        }

        $baseChargeMinor = Money::toMinor($rule?->base_charge ?? 120.00);
        $incrementalPerKgMinor = Money::toMinor($rule?->incremental_charge_per_kg ?? 20.00);
        $productMap = $products instanceof Collection ? $products->keyBy('id') : collect($products)->keyBy('id');

        if ($activeMode === 'primary') {
            // PRIMARY RULE:
            // Single book: based on its weight.
            // Multiple books: only the single heaviest book's charge is taken, all other books are minus (0 TK)!
            $maxSingleWeightGrams = 0;
            foreach ($quantities as $productId => $qty) {
                $product = $productMap->get($productId);
                $singleWeight = ($product && $product->weight_grams && $product->weight_grams > 0)
                    ? (int) $product->weight_grams
                    : self::DEFAULT_WEIGHT_GRAMS;
                $maxSingleWeightGrams = max($maxSingleWeightGrams, $singleWeight);
            }

            if ($maxSingleWeightGrams === 0) {
                $maxSingleWeightGrams = self::DEFAULT_WEIGHT_GRAMS;
            }

            $heaviestKg = (int) max(1, ceil($maxSingleWeightGrams / 1000.0));
            $additionalKg = max(0, $heaviestKg - 1);
            $additionalChargeMinor = $additionalKg * $incrementalPerKgMinor;
            $totalChargeMinor = $baseChargeMinor + $additionalChargeMinor;

            return [
                'zone_code' => $rule?->zone_code ?? $zoneCode,
                'zone_name' => $rule?->zone_name ?? 'Outside Dhaka',
                'shipping_method' => $shippingMethod,
                'method_name' => $rule?->method_name ?? 'হোম ডেলিভারি',
                'total_weight_grams' => $maxSingleWeightGrams,
                'total_weight_kg' => $heaviestKg,
                'base_charge' => $baseChargeMinor,
                'additional_charge' => $additionalChargeMinor,
                'charge' => $totalChargeMinor,
                'charge_formatted' => Money::fromMinor($totalChargeMinor),
                'is_offer_override' => false,
                'offer_id' => null,
                'calculation_mode' => 'primary',
                'mode_label' => 'প্রাইমারি রুল (সর্বোচ্চ ওজনের ১টি বইয়ের চার্জ, বাকি সব মাইনাস)',
            ];
        } else {
            // CUSTOM WEIGHT RULE:
            // Accumulated total weight: 1st kg base charge + extra kg * incremental rate
            $totalWeightGrams = 0;
            foreach ($quantities as $productId => $qty) {
                $product = $productMap->get($productId);
                $itemWeight = ($product && $product->weight_grams && $product->weight_grams > 0)
                    ? (int) $product->weight_grams
                    : self::DEFAULT_WEIGHT_GRAMS;
                $totalWeightGrams += $itemWeight * max(1, (int) $qty);
            }

            if ($totalWeightGrams === 0) {
                $totalWeightGrams = self::DEFAULT_WEIGHT_GRAMS;
            }

            $totalWeightKg = (int) max(1, ceil($totalWeightGrams / 1000.0));
            $additionalKg = max(0, $totalWeightKg - 1);
            $additionalChargeMinor = $additionalKg * $incrementalPerKgMinor;
            $totalChargeMinor = $baseChargeMinor + $additionalChargeMinor;

            return [
                'zone_code' => $rule?->zone_code ?? $zoneCode,
                'zone_name' => $rule?->zone_name ?? 'Outside Dhaka',
                'shipping_method' => $shippingMethod,
                'method_name' => $rule?->method_name ?? 'হোম ডেলিভারি',
                'total_weight_grams' => $totalWeightGrams,
                'total_weight_kg' => $totalWeightKg,
                'base_charge' => $baseChargeMinor,
                'additional_charge' => $additionalChargeMinor,
                'charge' => $totalChargeMinor,
                'charge_formatted' => Money::fromMinor($totalChargeMinor),
                'is_offer_override' => false,
                'offer_id' => null,
                'calculation_mode' => 'custom',
                'mode_label' => 'কাস্টম রুল (ওজন ভিত্তিক ক্রমবর্ধন চার্ট)',
            ];
        }
    }

    /**
     * Resolve zone from district and address text.
     */
    public function getSubAreaKeywords(): array
    {
        $settingValue = \App\Models\Setting::query()->where('key', 'delivery_sub_area_keywords')->value('value');
        if (!empty($settingValue)) {
            return array_values(array_filter(array_map('trim', explode(',', (string) $settingValue))));
        }

        return [
            'savar', 'সাভার',
            'gazipur', 'গাজীপুর',
            'keraniganj', 'কেরানীগঞ্জ',
            'tongi', 'টঙ্গী',
            'narayanganj', 'নারায়ণগঞ্জ',
            'dhamrai', 'ধামরাই',
            'ashulia', 'আশুলিয়া',
            'hemayetpur', 'হেমায়েতপুর',
            'rupganj', 'রূপগঞ্জ',
        ];
    }

    public function resolveZone(string $district, ?string $address = null): string
    {
        $normalizedDistrict = mb_strtolower(trim($district));
        $normalizedAddress = $address ? mb_strtolower(trim($address)) : '';
        $combined = $normalizedDistrict . ' ' . $normalizedAddress;

        $subAreaKeywords = $this->getSubAreaKeywords();
        foreach ($subAreaKeywords as $keyword) {
            if ($keyword !== '' && str_contains($combined, mb_strtolower($keyword))) {
                return 'dhaka_sub_area';
            }
        }

        $dhakaKeywords = ['dhaka', 'ঢাকা'];
        foreach ($dhakaKeywords as $kw) {
            if (str_contains($normalizedDistrict, $kw)) {
                return 'inside_dhaka';
            }
        }

        return 'outside_dhaka';
    }

    private ?Collection $allRules = null;

    private function getRule(string $zoneCode, string $shippingMethod): ?DeliveryZoneRule
    {
        if ($this->allRules === null) {
            $this->allRules = DeliveryZoneRule::query()->active()->get();
        }

        return $this->allRules
            ->where('zone_code', $zoneCode)
            ->where('shipping_method', $shippingMethod)
            ->first();
    }
}

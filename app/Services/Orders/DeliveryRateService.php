<?php

declare(strict_types=1);

namespace App\Services\Orders;

use App\Models\DeliveryRate;
use App\Support\Money;
use Illuminate\Support\Facades\Cache;

final class DeliveryRateService
{
    public function __construct(
        private readonly ?AutomatedDeliveryService $automated = null
    ) {
    }

    public function quote(
        string $district,
        int $eligibleSubtotalMinor = 0,
        mixed $products = [],
        array $quantities = [],
        mixed $appliedOffers = [],
        string $shippingMethod = 'home_delivery',
        ?string $address = null
    ): array {
        $district = trim($district);

        // 1. Offer Priority Override check
        $appliedOfferList = is_array($appliedOffers) ? $appliedOffers : ($appliedOffers instanceof \Illuminate\Support\Collection ? $appliedOffers->all() : []);
        $autoService = $this->automated ?? app(AutomatedDeliveryService::class);
        $zoneCode = $autoService->resolveZone($district, $address);

        foreach ($appliedOfferList as $offer) {
            if ($offer instanceof \App\Models\Offer) {
                $offerZoneCharge = $offer->getDeliveryChargeForZone($zoneCode, $shippingMethod);
                if ($offerZoneCharge !== null) {
                    $charge = Money::toMinor($offerZoneCharge);
                    return [
                        'id' => null,
                        'name' => (float) $offerZoneCharge == 0 ? 'ফ্রি ডেলিভারি (' . $offer->name . ')' : 'অফার স্পেশাল ডেলিভারি চার্জ',
                        'charge' => $charge,
                        'is_offer_override' => true,
                        'zone_code' => $zoneCode,
                    ];
                }
            }
        }

        // 2. Automated Rule Engine (Inside Dhaka, Dhaka Sub-Area, Outside Dhaka with weight tiers)
        $autoService = $this->automated ?? app(AutomatedDeliveryService::class);
        $autoResult = $autoService->calculate(
            district: $district,
            address: $address,
            products: $products,
            quantities: $quantities,
            appliedOffers: $appliedOfferList,
            shippingMethod: $shippingMethod
        );

        return [
            'id' => null,
            'name' => $autoResult['method_name'] . ' - ' . $autoResult['zone_name'],
            'charge' => (int) $autoResult['charge'],
            'zone_code' => $autoResult['zone_code'],
            'total_weight_kg' => $autoResult['total_weight_kg'],
            'base_charge' => $autoResult['base_charge'],
            'additional_charge' => $autoResult['additional_charge'],
        ];
    }

    public function clearCache(): void
    {
        Cache::forget('delivery-rates:active:v1');
    }
}

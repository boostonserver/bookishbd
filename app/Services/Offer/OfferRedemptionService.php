<?php

declare(strict_types=1);

namespace App\Services\Offer;

use App\Exceptions\OfferUnavailableException;
use App\Models\Offer;
use App\Models\OfferRedemption;
use App\Support\Money;
use Illuminate\Support\Facades\DB;

final class OfferRedemptionService
{
    public function redeem(
        int $offerId,
        int $orderId,
        ?int $customerId,
        int $discountMinor,
        string $currency,
        array $metadata = []
    ): OfferRedemption {
        if ($discountMinor < 1) {
            throw new OfferUnavailableException(
                'A redemption discount must be greater than zero.'
            );
        }

        $currency = strtoupper($currency);

        $redemption = DB::transaction(function () use (
            $offerId,
            $orderId,
            $customerId,
            $discountMinor,
            $currency,
            $metadata
        ): OfferRedemption {
            $existing = OfferRedemption::query()
                ->where('offer_id', $offerId)
                ->where('order_id', $orderId)
                ->first();

            if ($existing !== null) {
                return $existing;
            }

            /** @var Offer $offer */
            $offer = Offer::query()->lockForUpdate()->findOrFail($offerId);

            $existing = OfferRedemption::query()
                ->where('offer_id', $offerId)
                ->where('order_id', $orderId)
                ->first();

            if ($existing !== null) {
                return $existing;
            }

            if (! $offer->isCurrentlyActive()) {
                throw new OfferUnavailableException(
                    'The selected offer is no longer available.'
                );
            }

            if ($offer->currency !== $currency) {
                throw new OfferUnavailableException(
                    'The selected offer currency does not match the order currency.'
                );
            }

            if ($customerId !== null && $offer->per_customer_limit !== null) {
                $customerUsage = OfferRedemption::query()
                    ->where('offer_id', $offer->getKey())
                    ->where('customer_id', $customerId)
                    ->count();

                if ($customerUsage >= $offer->per_customer_limit) {
                    throw new OfferUnavailableException(
                        'The customer usage limit for this offer has been reached.'
                    );
                }
            }

            $decimals = (int) config("offers.currency_decimals.{$currency}", 2);
            $redemption = OfferRedemption::query()->create([
                'offer_id' => $offer->getKey(),
                'customer_id' => $customerId,
                'order_id' => $orderId,
                'discount_amount' => Money::fromMinor($discountMinor, $decimals),
                'currency' => $currency,
                'metadata' => $metadata,
                'redeemed_at' => now(),
            ]);

            $offer->increment('redemption_count');

            return $redemption;
        }, attempts: 3);

        if ($redemption->wasRecentlyCreated) {
            $this->clearCache();
        }

        return $redemption;
    }

    private function clearCache(): void
    {
        $key = (string) config('offers.cache.version_key', 'catalog:offers:version');

        if (! \Illuminate\Support\Facades\Cache::has($key)) {
            \Illuminate\Support\Facades\Cache::forever($key, 2);
            return;
        }

        \Illuminate\Support\Facades\Cache::increment($key);
    }
}

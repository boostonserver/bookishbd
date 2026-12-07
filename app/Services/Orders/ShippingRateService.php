<?php

declare(strict_types=1);

namespace App\Services\Orders;

/**
 * @deprecated Use DeliveryRateService directly for new code.
 *
 * Retained as a compatibility adapter so legacy callers receive the same
 * database-backed delivery pricing as the checkout pipeline.
 */
final class ShippingRateService
{
    public function __construct(private readonly DeliveryRateService $deliveryRates)
    {
    }

    public function calculate(string $district, int $subtotalMinor): int
    {
        return (int) $this->deliveryRates->quote($district, $subtotalMinor)['charge'];
    }
}

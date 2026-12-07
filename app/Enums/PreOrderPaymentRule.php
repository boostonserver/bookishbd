<?php

declare(strict_types=1);

namespace App\Enums;

enum PreOrderPaymentRule: string
{
    case DeliveryOnly = 'delivery_only';
    case FixedAdvance = 'fixed_advance';
    case Percentage = 'percentage';
    case Full = 'full';

    public function label(): string
    {
        return match ($this) {
            self::DeliveryOnly => 'Delivery charge only',
            self::FixedAdvance => 'Fixed advance amount',
            self::Percentage => 'Percentage of product amount',
            self::Full => 'Full payment',
        };
    }
}

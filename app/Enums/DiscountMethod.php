<?php

declare(strict_types=1);

namespace App\Enums;

enum DiscountMethod: string
{
    case Percentage = 'percentage';
    case FixedAmount = 'fixed_amount';
    case FixedPrice = 'fixed_price';

    public function label(): string
    {
        return match ($this) {
            self::Percentage => 'Percentage off',
            self::FixedAmount => 'Fixed amount off',
            self::FixedPrice => 'Fixed promotional price',
        };
    }
}

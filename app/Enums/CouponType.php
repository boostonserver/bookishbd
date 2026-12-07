<?php

declare(strict_types=1);

namespace App\Enums;

enum CouponType: string
{
    case Percentage = 'percentage';
    case FixedCart = 'fixed_cart';
    case FreeShipping = 'free_shipping';

    public function label(): string
    {
        return match ($this) {
            self::Percentage => 'Percentage discount (%)',
            self::FixedCart => 'Fixed cart discount (৳)',
            self::FreeShipping => 'Free shipping (৳০ ডেলিভারি চার্জ)',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::Percentage => 'badge-primary',
            self::FixedCart => 'badge-success',
            self::FreeShipping => 'badge-info',
        };
    }
}

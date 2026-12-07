<?php

declare(strict_types=1);

namespace App\Enums;

enum OrderLineType: string
{
    case Regular = 'regular';
    case Combo = 'combo';
    case PreOrder = 'preorder';

    public function label(): string
    {
        return match ($this) {
            self::Regular => 'Regular',
            self::Combo => 'Combo',
            self::PreOrder => 'Pre-order',
        };
    }
}

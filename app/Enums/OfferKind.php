<?php

declare(strict_types=1);

namespace App\Enums;

enum OfferKind: string
{
    case SpecialDiscount = 'special_discount';
    case Publisher = 'publisher';
    case Combo = 'combo';

    public function label(): string
    {
        return match ($this) {
            self::SpecialDiscount => 'Special discount (বিশেষ ছাড়)',
            self::Publisher => 'Publisher offer (প্রকাশনীভিত্তিক অফার)',
            self::Combo => 'Combo offer (কম্বো অফার)',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::SpecialDiscount => 'fas fa-percent',
            self::Publisher => 'fas fa-book-open',
            self::Combo => 'fas fa-boxes',
        };
    }
}

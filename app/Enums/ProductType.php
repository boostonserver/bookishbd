<?php

namespace App\Enums;

enum ProductType: string
{
    case Simple = 'simple';
    case Virtual = 'virtual';
    case Digital = 'digital';

    public function label(): string
    {
        return match ($this) {
            self::Simple => 'Simple / Physical',
            self::Virtual => 'Virtual / Service',
            self::Digital => 'Digital Download',
        };
    }
}

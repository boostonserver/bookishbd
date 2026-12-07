<?php

namespace App\Services\Orders;

final class OrderNumberGenerator
{
    public function generate(string $publicId): string
    {
        return 'BB-'.now()->format('ymd').'-'.strtoupper(substr($publicId, -8));
    }
}

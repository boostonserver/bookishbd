<?php

namespace App\Exceptions;

use RuntimeException;

class StaleProductVersionException extends RuntimeException
{
    public static function forProduct(int $productId): self
    {
        return new self("Product [{$productId}] was changed by another administrator.");
    }
}

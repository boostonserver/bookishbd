<?php

declare(strict_types=1);

namespace Tests\Feature\Offers;

use App\Support\Money;
use PHPUnit\Framework\TestCase;

final class MoneyTest extends TestCase
{
    public function test_decimal_amounts_are_converted_without_float_arithmetic(): void
    {
        $this->assertSame(123456, Money::toMinor('1234.56'));
        $this->assertSame('1234.56', Money::fromMinor(123456));
        $this->assertSame(1235, Money::toMinor('12.345'));
        $this->assertSame(124, Money::toMinor('123.6', 0));
        $this->assertSame('124', Money::fromMinor(124, 0));
    }

    public function test_percentage_discount_is_rounded_to_the_nearest_minor_unit(): void
    {
        $this->assertSame(1250, Money::percentageDiscount(10000, '12.5000'));
    }
}

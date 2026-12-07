<?php

declare(strict_types=1);

namespace App\Support;

use InvalidArgumentException;

final class Money
{
    public static function toMinor(int|float|string $amount, int $decimals = 0): int
    {
        self::assertDecimals($decimals);

        $value = trim((string) $amount);

        if (! preg_match('/^-?\d+(?:\.\d+)?$/', $value)) {
            throw new InvalidArgumentException("Invalid monetary value [{$value}].");
        }

        $negative = str_starts_with($value, '-');
        $value = ltrim($value, '-');
        [$whole, $fraction] = array_pad(explode('.', $value, 2), 2, '');

        if ($decimals === 0) {
            $minor = (int) $whole;
        } else {
            $factor = 10 ** $decimals;
            $fraction = substr(str_pad($fraction, $decimals, '0'), 0, $decimals);
            $minor = ((int) $whole * $factor) + (int) $fraction;
        }

        return $negative ? -$minor : $minor;
    }

    public static function fromMinor(int $amount, int $decimals = 0): string
    {
        self::assertDecimals($decimals);

        $negative = $amount < 0;
        $amount = abs($amount);

        if ($decimals === 0) {
            $formatted = (string) $amount;
        } else {
            $factor = 10 ** $decimals;
            $formatted = intdiv($amount, $factor).'.'.str_pad(
                (string) ($amount % $factor),
                $decimals,
                '0',
                STR_PAD_LEFT
            );
        }

        return $negative ? '-'.$formatted : $formatted;
    }

    /**
     * Calculate a percentage using basis points (10000 = 100%).
     */
    public static function percentage(int $amountMinor, int $basisPoints): int
    {
        if ($amountMinor === 0 || $basisPoints === 0) {
            return 0;
        }

        $negative = ($amountMinor < 0) xor ($basisPoints < 0);
        $amount = abs($amountMinor);
        $points = abs($basisPoints);

        // Avoid overflowing 64-bit integers when large catalog values are
        // multiplied by basis points. Split the calculation around 10,000.
        $whole = intdiv($amount, 10_000) * $points;
        $remainder = intdiv(($amount % 10_000) * $points, 10_000);
        $result = $whole + $remainder;

        return $negative ? -$result : $result;
    }

    /**
     * Alias retained for offer-domain readability.
     */
    public static function percentageDiscount(int $amountMinor, int|float|string $percentage): int
    {
        $basisPoints = (int) round((float) $percentage * 100);

        return self::percentage($amountMinor, max(0, min(10_000, $basisPoints)));
    }

    private static function assertDecimals(int $decimals): void
    {
        if ($decimals < 0 || $decimals > 6) {
            throw new InvalidArgumentException('Money decimals must be between 0 and 6.');
        }
    }
}

<?php

namespace App\Support;

final class BangladeshPhone
{
    private const BENGALI_DIGITS = [
        '০' => '0',
        '১' => '1',
        '২' => '2',
        '৩' => '3',
        '৪' => '4',
        '৫' => '5',
        '৬' => '6',
        '৭' => '7',
        '৮' => '8',
        '৯' => '9',
    ];

    public static function normalize(?string $value): string
    {
        $value = strtr(trim((string) $value), self::BENGALI_DIGITS);
        $digits = preg_replace('/\D+/', '', $value) ?? '';

        if (str_starts_with($digits, '880') && strlen($digits) === 13) {
            $digits = substr($digits, 2);
        }

        if (strlen($digits) === 10 && preg_match('/^1[3-9]\d{8}$/', $digits) === 1) {
            $digits = '0'.$digits;
        }

        return $digits;
    }

    /**
     * Produce indexed lookup candidates for canonical and legacy stored values.
     *
     * @return list<string>
     */
    public static function lookupCandidates(?string $value): array
    {
        $canonical = self::normalize($value);

        if ($canonical === '') {
            return [];
        }

        return array_values(array_unique([
            $canonical,
            '88'.$canonical,
            '+88'.$canonical,
        ]));
    }

    public static function isValid(?string $value): bool
    {
        return preg_match('/^01[3-9]\d{8}$/', self::normalize($value)) === 1;
    }
}

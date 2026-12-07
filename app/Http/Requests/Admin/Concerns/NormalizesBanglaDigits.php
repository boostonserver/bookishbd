<?php

namespace App\Http\Requests\Admin\Concerns;

trait NormalizesBanglaDigits
{
    protected function normalizeBangladeshPhone(?string $value): string
    {
        $phone = preg_replace('/[\s-]+/', '', $this->normalizeBanglaDigits($value) ?? '');

        if (str_starts_with($phone, '+88')) {
            $phone = substr($phone, 3);
        } elseif (str_starts_with($phone, '88') && strlen($phone) === 13) {
            $phone = substr($phone, 2);
        }

        return $phone;
    }

    protected function normalizeBanglaDigits(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }

        return strtr($value, [
            '০' => '0', '১' => '1', '২' => '2', '৩' => '3', '৪' => '4',
            '৫' => '5', '৬' => '6', '৭' => '7', '৮' => '8', '৯' => '9',
        ]);
    }
}

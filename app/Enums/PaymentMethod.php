<?php

declare(strict_types=1);

namespace App\Enums;

enum PaymentMethod: string
{
    case CashOnDelivery = 'cod';
    case BkashMerchant = 'bkash_merchant';
    case BkashPersonal = 'bkash_personal';
    case BankTransfer = 'bank_transfer';
    case Bkash = 'bkash';
    case Nagad = 'nagad';
    case Rocket = 'rocket';
    case Wallet = 'wallet';

    public function label(): string
    {
        return match ($this) {
            self::CashOnDelivery => 'Cash on delivery',
            self::BkashMerchant => 'bKash Online (Merchant API)',
            self::BkashPersonal => 'bKash Personal (Send Money)',
            self::BankTransfer => 'Bank Transfer',
            self::Bkash => 'bKash',
            self::Nagad => 'Nagad',
            self::Rocket => 'Rocket',
            self::Wallet => 'Wallet Balance',
        };
    }

    public function bengaliLabel(): string
    {
        return match ($this) {
            self::CashOnDelivery => 'ক্যাশ অন ডেলিভারি',
            self::BkashMerchant => 'বিকাশ অনলাইন পেমেন্ট (তাৎক্ষণিক)',
            self::BkashPersonal => 'বিকাশ পার্সোনাল (সেন্ড মানি)',
            self::BankTransfer => 'ব্যাংক ট্রান্সফার / ডিপোজিট',
            self::Bkash => 'বিকাশ',
            self::Nagad => 'নগদ',
            self::Rocket => 'রকেট',
            self::Wallet => 'ওয়ালেট ব্যালেন্স',
        };
    }

    public function isCashOnDelivery(): bool
    {
        return $this === self::CashOnDelivery;
    }

    public function isManual(): bool
    {
        return in_array($this, [
            self::BkashPersonal,
            self::BankTransfer,
        ], true);
    }

    public function isAutoGateway(): bool
    {
        return $this === self::BkashMerchant;
    }

    public function isBkash(): bool
    {
        return in_array($this, [
            self::BkashMerchant,
            self::BkashPersonal,
            self::Bkash,
        ], true);
    }
}

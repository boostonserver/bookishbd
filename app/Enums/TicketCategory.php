<?php

declare(strict_types=1);

namespace App\Enums;

enum TicketCategory: string
{
    case NewBookRequest = 'new_book_request';
    case StockUpdate = 'stock_update';
    case RoyaltyPayment = 'royalty_payment';
    case TechnicalSupport = 'technical_support';
    case GeneralInquiry = 'general_inquiry';

    public function label(): string
    {
        return match ($this) {
            self::NewBookRequest => '📦 নতুন বই যুক্ত করার আবেদন (New Book Request)',
            self::StockUpdate => '📊 স্টক আপডেট অনুরোধ (Stock Update Request)',
            self::RoyaltyPayment => '💰 রয়্যালটি ও পেমেন্ট সংক্রান্ত (Royalty & Payment)',
            self::TechnicalSupport => '🛠️ কারিগরি ও প্রযুক্তিগত সহায়তা (Technical Support)',
            self::GeneralInquiry => '💬 সাধারণ জিজ্ঞাসা (General Inquiry)',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::NewBookRequest => 'fas fa-book',
            self::StockUpdate => 'fas fa-boxes',
            self::RoyaltyPayment => 'fas fa-money-bill-wave',
            self::TechnicalSupport => 'fas fa-tools',
            self::GeneralInquiry => 'fas fa-comment-dots',
        };
    }
}

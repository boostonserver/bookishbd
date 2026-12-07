<?php

declare(strict_types=1);

namespace App\Enums;

enum TicketStatus: string
{
    case Open = 'open';
    case InProgress = 'in_progress';
    case WaitingReply = 'waiting_reply';
    case Resolved = 'resolved';
    case Closed = 'closed';

    public function label(): string
    {
        return match ($this) {
            self::Open => 'উন্মুক্ত (Open)',
            self::InProgress => 'প্রক্রিয়াধীন (In Progress)',
            self::WaitingReply => 'উত্তরের অপেক্ষায় (Waiting Reply)',
            self::Resolved => 'সমাধানকৃত (Resolved)',
            self::Closed => 'বন্ধ (Closed)',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::Open => 'badge-primary',
            self::InProgress => 'badge-info',
            self::WaitingReply => 'badge-warning',
            self::Resolved => 'badge-success',
            self::Closed => 'badge-secondary',
        };
    }
}

<?php

declare(strict_types=1);

namespace App\Enums;

enum PreOrderStatus: string
{
    case Draft = 'draft';
    case Scheduled = 'scheduled';
    case Active = 'active';
    case Delayed = 'delayed';
    case Paused = 'paused';
    case Ready = 'ready';
    case Released = 'released';
    case Ended = 'ended';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Draft',
            self::Scheduled => 'Scheduled',
            self::Active => 'Active',
            self::Delayed => 'Delayed',
            self::Paused => 'Paused',
            self::Ready => 'Ready for Fulfillment',
            self::Released => 'Released',
            self::Ended => 'Ended',
            self::Cancelled => 'Cancelled',
        };
    }

    public function acceptsOrders(): bool
    {
        return in_array($this, [self::Scheduled, self::Active, self::Delayed], true);
    }
}

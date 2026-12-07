<?php

declare(strict_types=1);

namespace App\Enums;

enum PreOrderFulfillmentStatus: string
{
    case Pending = 'pending';
    case Approved = 'approved';
    case Delayed = 'delayed';
    case Ready = 'ready';
    case Released = 'released';
    case Cancelled = 'cancelled';
}

<?php

namespace App\Enums;

enum InventoryMovementType: string
{
    case OrderPlaced = 'order_placed';
    case OrderCancelled = 'order_cancelled';
    case ManualAdjustment = 'manual_adjustment';
    case ReturnReceived = 'return_received';
}

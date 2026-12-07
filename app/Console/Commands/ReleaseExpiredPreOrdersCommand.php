<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Services\PreOrder\PreOrderService;
use Illuminate\Console\Command;

final class ReleaseExpiredPreOrdersCommand extends Command
{
    protected $signature = 'preorder:release-expired';

    protected $description = 'Convert expired or released pre-order books back to regular orderable books.';

    public function handle(PreOrderService $preOrders): int
    {
        $converted = $preOrders->releaseExpired();

        $this->info("Converted {$converted} expired/released pre-order configuration(s) to regular order.");

        return self::SUCCESS;
    }
}

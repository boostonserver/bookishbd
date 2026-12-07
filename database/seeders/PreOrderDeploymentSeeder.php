<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/**
 * Production-safe feature bootstrap.
 *
 * Unlike DatabaseSeeder, this does not create demo users, products or orders
 * and does not restart queue workers. It only installs configuration/default
 * delivery data and synchronizes permission definitions.
 */
final class PreOrderDeploymentSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            PreOrderSettingSeeder::class,
            DeliveryRateSeeder::class,
            PermissionSeeder::class,
        ]);
    }
}

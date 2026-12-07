<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Artisan;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Artisan::call('queue:restart');

        $this->call([
            SettingSeeder::class,
            DeliveryRateSeeder::class,
            DeliveryZoneRuleSeeder::class,
            UserSeeder::class,
            PermissionSeeder::class,
            AdminSeeder::class,
            AuthorSeeder::class,
            CustomerSeeder::class,
            ThemeSeeder::class,
            SliderSeeder::class,
            CategorySeeder::class,
            ProductSeeder::class,
            PreOrderProductSeeder::class,
            OfferSeeder::class,
            OrderSeeder::class,
            PageSeeder::class,
        ]);

        // Insert test user
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
    }
}

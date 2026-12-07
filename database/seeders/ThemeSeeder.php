<?php

namespace Database\Seeders;

use App\Models\Theme;
use Illuminate\Database\Seeder;

class ThemeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Theme::updateOrCreate(
            [
                'slug' => 'default',
            ],
            Theme::factory()
                ->default()
                ->make()
                ->getAttributes()

        );
    }
}

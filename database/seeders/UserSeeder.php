<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create role if not exists
        $adminRole = Role::firstOrCreate([
            'name' => 'Super User'
        ]);

        // Create user
        $user = User::factory()->create([
            'name' => 'Abedin',
            'email' => 'pjoy813@gmail.com',
        ]);

        // Assign role
        $user->assignRole($adminRole);

        // User Factory
        User::factory(50)->create();
    }
}
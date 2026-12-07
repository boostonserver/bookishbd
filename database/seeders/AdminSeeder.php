<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        // Create Admin
        $admin = Admin::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@admin.com',
        ]);

        // Create Abedin
        $abedin = Admin::factory()->create([
            'name' => 'Abedin',
            'email' => 'pjoy813@gmail.com',
        ]);

        // Create role if not exists
        $adminRole = Role::firstOrCreate([
            'name' => 'Super Admin',
            'guard_name' => 'admin',
        ]);

        // Assign Permission 
        $permissions = Permission::where('guard_name', 'admin')->get();
        $admin->syncPermissions($permissions);
        $abedin->syncPermissions($permissions);

        $this->command->info('Admins seeded successfully.');

        // Assign role
        $admin->assignRole($adminRole);
        $abedin->assignRole($adminRole);

        // Admin Factory
        Admin::factory(5)->create();
    }
}

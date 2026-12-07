<?php

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class CustomerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Customer
        $customer = Customer::factory()->create([
            'name' => 'Customer',
            'email' => 'customer@customer.com',
        ]);

        // Create Abedin
        $abedin = Customer::factory()->create([
            'name' => 'Abedin',
            'email' => 'pjoy813@gmail.com',
        ]);

        // Create role if not exists
        $customerRole = Role::firstOrCreate([
            'name' => 'Super Customer',
            'guard_name' => 'customer',
        ]);

        // Assign Permission 
        $permissions = Permission::where('guard_name', 'customer')->get();
        $customer->syncPermissions($permissions);
        $abedin->syncPermissions($permissions);

        $this->command->info('Customers seeded successfully.');

        // Assign role
        $customer->assignRole($customerRole);
        $abedin->assignRole($customerRole);

        // Customer Factory
        Customer::factory(5)->create();
    }
}

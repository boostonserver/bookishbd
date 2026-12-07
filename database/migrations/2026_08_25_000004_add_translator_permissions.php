<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            'translator.view',
            'translator.create',
            'translator.update',
            'translator.delete',
            'translator.restore',
            'translator.force-delete',
        ];

        foreach ($permissions as $permissionName) {
            Permission::firstOrCreate([
                'name' => $permissionName,
                'guard_name' => 'admin',
            ]);
        }

        // Assign to Super Admin / all admin roles
        $adminRoles = Role::where('guard_name', 'admin')->get();
        foreach ($adminRoles as $role) {
            $role->givePermissionTo($permissions);
        }

        app()[PermissionRegistrar::class]->forgetCachedPermissions();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            'translator.view',
            'translator.create',
            'translator.update',
            'translator.delete',
            'translator.restore',
            'translator.force-delete',
        ];

        Permission::where('guard_name', 'admin')
            ->whereIn('name', $permissions)
            ->delete();

        app()[PermissionRegistrar::class]->forgetCachedPermissions();
    }
};

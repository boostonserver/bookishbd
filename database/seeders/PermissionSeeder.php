<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Admin;
use App\Services\PermissionService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

final class PermissionSeeder extends Seeder
{
    private const GUARD_NAME = 'admin';

    /**
     * Seed all admin-panel permissions.
     */
    public function run(): void
    {
        $permissionRegistrar = app(PermissionRegistrar::class);

        /*
        |--------------------------------------------------------------------------
        | Clear permission caches before seeding
        |--------------------------------------------------------------------------
        */
        $permissionRegistrar->forgetCachedPermissions();
        Cache::forget('permissions.all');

        /*
        |--------------------------------------------------------------------------
        | Create permissions
        |--------------------------------------------------------------------------
        */
        foreach ($this->permissions() as $permissionName) {
            Permission::query()->firstOrCreate([
                'name' => $permissionName,
                'guard_name' => self::GUARD_NAME,
            ]);
        }

        // Keep the canonical Super Admin role aligned with all admin-guard permissions.
        // This avoids requiring AdminSeeder (which creates accounts) in production.
        $superAdmin = Role::query()->firstOrCreate([
            'name' => 'Super Admin',
            'guard_name' => self::GUARD_NAME,
        ]);

        $superAdmin->syncPermissions(
            Permission::query()->where('guard_name', self::GUARD_NAME)->get()
        );

        /*
        |--------------------------------------------------------------------------
        | Clear caches after permission changes
        |--------------------------------------------------------------------------
        */
        $permissionRegistrar->forgetCachedPermissions();
        Cache::forget('permissions.all');

        /*
        |--------------------------------------------------------------------------
        | Clear cached permissions for existing admins
        |--------------------------------------------------------------------------
        */
        $permissionService = app(PermissionService::class);

        Admin::query()
            ->select(['id'])
            ->chunkById(
                100,
                function ($admins) use ($permissionService): void {
                    foreach ($admins as $admin) {
                        /** @var Admin $admin */
                        $permissionService->forget($admin);
                    }
                }
            );

        $this->command?->info(
            sprintf(
                '%d admin permissions seeded and permission caches cleared successfully.',
                count($this->permissions())
            )
        );
    }

    /**
     * Build the complete permission list.
     *
     * @return array<int, string>
     */
    private function permissions(): array
    {
        $permissions = [];

        foreach ($this->modules() as $module => $actions) {
            foreach ($actions as $action) {
                $permissions[] = "{$module}.{$action}";
            }
        }

        return $permissions;
    }

    /**
     * Define admin-panel permission modules and actions.
     *
     * IMPORTANT:
     * Do not casually rename existing permission keys.
     * Permission names may already be assigned to roles/admins
     * in a production database.
     *
     * @return array<string, array<int, string>>
     */
    private function modules(): array
    {
        return [
            /*
            |--------------------------------------------------------------------------
            | Core
            |--------------------------------------------------------------------------
            */
            'dashboard' => [
                'view',
            ],

            'setting' => [
                'view',
                'update',
            ],

            /*
            |--------------------------------------------------------------------------
            | Storefront / Catalog
            |--------------------------------------------------------------------------
            */
            'slider' => [
                'view',
                'create',
                'update',
                'delete',
            ],

            'category' => [
                'view',
                'create',
                'update',
                'delete',
            ],

            'product' => [
                'view',
                'create',
                'update',
                'delete',
                'restore',
                'force-delete',
            ],

            'orders' => [
                'view',
                'create',
                'update',
                'delete',
                'restore',
                'force-delete',
            ],

            'offer' => [
                'view',
                'create',
                'update',
                'delete',
                'restore',
                'force-delete',
            ],

            'coupon' => [
                'view',
                'create',
                'update',
                'delete',
                'restore',
                'force-delete',
            ],

            'delivery-charge' => [
                'view',
                'create',
                'update',
                'delete',
            ],

            'documentation' => [
                'view',
                'create',
                'update',
                'delete',
                'restore',
                'force-delete',
            ],

            /*
            |--------------------------------------------------------------------------
            | User Management
            |--------------------------------------------------------------------------
            */
            'customer' => [
                'view',
                'create',
                'update',
                'delete',
                'restore',
                'force-delete',
            ],

            'author' => [
                'view',
                'create',
                'update',
                'delete',
                'restore',
                'force-delete',
            ],

            'publisher' => [
                'view',
                'create',
                'update',
                'delete',
                'restore',
                'force-delete',
            ],

            /*
            |--------------------------------------------------------------------------
            | Administrator Management
            |--------------------------------------------------------------------------
            */
            'admin' => [
                'view',
                'create',
                'update',
                'delete',
                'restore',

                /*
                 * Existing production permission.
                 *
                 * Keep "force_delete" unless you also migrate every existing
                 * role/admin permission reference to "force-delete".
                 */
                'force_delete',

                /*
                 * Generates:
                 * admin.permission.manage
                 */
                'permission.manage',
            ],

            /*
            |--------------------------------------------------------------------------
            | System Maintenance Console
            |--------------------------------------------------------------------------
            |
            | Generates:
            |
            | system.maintenance.view
            | system.maintenance.execute
            |
            */
            'system' => [
                'maintenance.view',
                'maintenance.execute',
            ],
        ];
    }
}

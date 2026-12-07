<?php

namespace App\Services;

use App\Models\Admin;
use Illuminate\Support\Facades\Cache;

class PermissionService
{
    /**
     * Retrieve all permissions for the given admin.
     *
     * Uses caching to minimize database queries since permission checks
     * are frequently executed across the application.
     *
     * @param  Admin  $admin
     * @return array<string>
     */
    public function getUserPermissions(Admin $admin): array
    {
        return Cache::remember(
            $this->cacheKey($admin->id),
            now()->addMinutes(30),
            fn() => $admin->getAllPermissions()->pluck('name')->toArray()
        );
    }

    /**
     * Determine if the given admin has a specific permission.
     *
     * This method relies on cached permissions for performance.
     *
     * @param  Admin   $admin
     * @param  string  $permission
     * @return bool
     */
    public function hasPermission(Admin $admin, string $permission): bool
    {
        $permissions = $this->getUserPermissions($admin);

        return in_array($permission, $permissions, true);
    }

    /**
     * Clear cached permissions for a specific admin.
     *
     * Should be called whenever roles or permissions are updated
     * to ensure fresh data is used on subsequent checks.
     *
     * @param  Admin  $admin
     * @return void
     */
    public function forget(Admin $admin): void
    {
        Cache::forget($this->cacheKey($admin->id));
    }

    /**
     * Generate a unique cache key for storing admin permissions.
     *
     * @param  int  $userId
     * @return string
     */
    protected function cacheKey(int $userId): string
    {
        return "user_permissions_{$userId}";
    }

    /**
     * Convert a permission string into a human-readable label.
     *
     * Example:
     *  "orders.create" → "Create Order"
     *  "admin.force_delete" → "Delete Permanently"
     *
     * @param  string  $permission
     * @return string
     */
    public function permissionLabel(string $permission): string
    {
        $parts = explode('.', $permission);
        if (count($parts) > 1) {
            $action = array_pop($parts);
            return ucwords(str_replace(['_', '-'], ' ', $action));
        }

        return ucwords(str_replace(['_', '-'], ' ', $permission));
    }

    /**
     * Get module identifier for grouping permissions.
     */
    public function getModule(string $permission): string
    {
        $parts = explode('.', $permission);
        if (count($parts) >= 3 && $parts[0] === 'system') {
            return 'system.' . $parts[1];
        }

        return $parts[0];
    }

    /**
     * Get human-friendly module display title with Bangla.
     */
    public function getModuleTitle(string $module): string
    {
        return match ($module) {
            'dashboard' => '📊 Dashboard (ড্যাশবোর্ড)',
            'orders' => '📦 Order Management (অর্ডার ব্যবস্থাপনা)',
            'product' => '📚 Products / Books (বই ও প্রোডাক্ট)',
            'customer' => '👥 Customers (গ্রাহক ব্যবস্থাপনা)',
            'author' => '✍️ Authors (লেখক ব্যবস্থাপনা)',
            'publisher' => '🏢 Publishers (প্রকাশক ব্যবস্থাপনা)',
            'translator' => '🌐 Translators (অনুবাদক)',
            'category' => '📂 Categories & Subjects (ক্যাটাগরি)',
            'offer' => '🏷️ Offers & Discounts (অফার ও ডিসকাউন্ট)',
            'slider' => '🖼️ Hero Sliders (স্লাইডার)',
            'delivery-charge' => '🚚 Delivery Charges (ডেলিভারি চার্জ)',
            'setting' => '⚙️ Application Settings (সেটিংস)',
            'admin' => '🛡️ Admin Management (অ্যাডমিন কন্ট্রোল)',
            'system.maintenance' => '🛠️ System Maintenance (রক্ষণাবেক্ষণ)',
            'documentation' => '📖 Documentation (ডকুমেন্টেশন)',
            default => '📁 ' . ucfirst(str_replace(['_', '-'], ' ', $module)),
        };
    }
}
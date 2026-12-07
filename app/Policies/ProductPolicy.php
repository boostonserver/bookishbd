<?php

namespace App\Policies;

use App\Models\Admin;
use App\Models\Product;

class ProductPolicy
{
    /**
     * Determine whether the admin can view any models.
     */
    public function viewAny(Admin $admin): bool
    {
        return $admin->can('product.view');
    }

    /**
     * Determine whether the admin can view the model.
     */
    public function view(Admin $admin, ?Product $product = null): bool
    {
        return $admin->can('product.view');
    }

    /**
     * Determine whether the admin can create models.
     */
    public function create(Admin $admin): bool
    {
        return $admin->can('product.create');
    }

    /**
     * Determine whether the admin can update the model.
     */
    public function update(Admin $admin, ?Product $product = null): bool
    {
        return $admin->can('product.update');
    }

    /**
     * Determine whether the admin can delete the model.
     */
    public function delete(Admin $admin, ?Product $product = null): bool
    {
        return $admin->can('product.delete');
    }

    /**
     * Determine whether the admin can restore the model.
     */
    public function restore(Admin $admin, ?Product $product = null): bool
    {
        return $admin->can('product.restore');
    }

    /**
     * Determine whether the admin can permanently delete the model.
     */
    public function forceDelete(Admin $admin, ?Product $product = null): bool
    {
        return $admin->can('product.force-delete');
    }
}

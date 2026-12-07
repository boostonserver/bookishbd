<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Admin;
use App\Models\Offer;

final class OfferPolicy
{
    public function viewAny(Admin $admin): bool
    {
        return $admin->can('offer.view');
    }

    public function view(Admin $admin, ?Offer $offer = null): bool
    {
        return $admin->can('offer.view');
    }

    public function create(Admin $admin): bool
    {
        return $admin->can('offer.create');
    }

    public function update(Admin $admin, ?Offer $offer = null): bool
    {
        return $admin->can('offer.update');
    }

    public function delete(Admin $admin, ?Offer $offer = null): bool
    {
        return $admin->can('offer.delete');
    }

    public function restore(Admin $admin, ?Offer $offer = null): bool
    {
        return $admin->can('offer.restore');
    }

    public function forceDelete(Admin $admin, ?Offer $offer = null): bool
    {
        return $admin->can('offer.force-delete');
    }
}

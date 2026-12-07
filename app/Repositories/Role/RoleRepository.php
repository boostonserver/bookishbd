<?php

namespace App\Repositories\Role;

use App\Models\Role;
use App\Repositories\BaseRepository;
use Illuminate\Database\Eloquent\Builder;

class RoleRepository extends BaseRepository implements RoleRepositoryInterface
{
    public function __construct(Role $model)
    {
        $this->model = $model;
    }

    public function datatableQuery(): Builder
    {
        $status = request('status');

        $query = $this->getQuery();

        if ($status === 'active') {
            $query->withoutTrashed()->where('status', 1);
        }

        if ($status === 'inactive') {
            $query->withoutTrashed()->where('status', 0);
        }

        if ($status === 'trashed') {
            $query->onlyTrashed();
        }

        $query->withCount(['permissions', 'users']);

        return $query;
    }

    public function getQuery(): Builder
    {
        return $this->model
            ->newQuery()
            ->orderByDesc('id')
            ->withTrashed();
    }
}
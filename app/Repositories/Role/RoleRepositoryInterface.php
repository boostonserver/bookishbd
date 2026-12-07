<?php

namespace App\Repositories\Role;

use Illuminate\Database\Eloquent\Builder;

interface RoleRepositoryInterface
{
    public function datatableQuery(): Builder;
}

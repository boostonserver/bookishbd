<?php

namespace App\Services;

use App\Models\Role;
use App\Repositories\Role\RoleRepositoryInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class RoleService 
{
    protected RoleRepositoryInterface $repository;

    public function __construct(RoleRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function find(int $id)
    {
        return $this->repository->find($id);
    }

    public function findMany(array $ids)
    {
        return $this->repository->findMany($ids);
    }

    public function create(array $data)
    {
        return $this->repository->create($data);
    }

    public function store(array $data): Role
    {
        return DB::transaction(function () use ($data) {
            $data['guard_name'] = 'web';
            $city = $this->repository->create($data);

            return $city;
        });
    }
    
    public function update(Model $model, array $data)
    {
        return $this->repository->update($model, $data);
    }

    public function delete(Model $model)
    {
        return $this->repository->delete($model);
    }

    public function restore(Model $model)
    {
        return $this->repository->restore($model);
    }

    public function forceDelete(Model $model)
    {
        return $this->repository->forceDelete($model);
    }
}
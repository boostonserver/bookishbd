<?php

namespace App\Repositories;

use Illuminate\Database\Eloquent\Model;

interface BaseRepositoryInterface
{
    public function find(int $id);

    public function findMany(array $ids);

    public function getQuery();

    public function create(array $data);

    public function update(Model $model, array $data);

    public function delete(Model $model);

    public function restore(Model $model);

    public function forceDelete(Model $model);
}

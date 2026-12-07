<?php

namespace App\Repositories;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

abstract class BaseRepository
{
    protected Model $model;

    public function find(int $id): Model
    {
        return $this->model
            ->newQuery()
            ->withTrashed()
            ->findOrFail($id);
    }

    public function findMany(array $ids): Collection
    {
        return $this->model
            ->newQuery()
            ->withTrashed()
            ->whereIn('id', $ids)
            ->get();
    }

    public function getQuery(): Builder
    {
        return $this->model
            ->newQuery()
            ->withTrashed();
    }
    
    public function create(array $data): Model
    {
        return $this->model->create($data);
    }

    public function update(Model $model, array $data): bool
    {
        return $model->update($data);
    }

    public function delete(Model $model): bool
    {
        return $model->delete();
    }

    public function restore(Model $model): bool
    {
        return $model->restore();
    }

    public function forceDelete(Model $model): bool
    {
        return $model->forceDelete();
    }
}
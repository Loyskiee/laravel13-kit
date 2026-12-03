<?php

namespace App\Repositories;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class BaseRepository implements BaseRepositoryInterface
{
    public function __construct(protected Model $model) {}

    
    public function all(): Collection
    {
       return $this->model->all();
    }

    
    public function paginate(int $perPage = 10): LengthAwarePaginator
    {
        return $this->model->paginate($perPage);
    }

 
    public function find(int $id): Model
    {
        return $this->model->find($id);
    }

 
    public function create(array $attributes): Model
    {
        return $this->model->create($attributes);
    }

 
    public function update(array $attributes, Model $model): Model
    {
        $model->update($attributes);

        return $model;
    }

 
    public function delete(Model $model): bool
    {
        return $model->delete();
    }
}
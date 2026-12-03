<?php

namespace App\Repositories;

use BaconQrCode\Common\Mode;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface BaseRepositoryInterface 
{
    public function all(): Collection;
    public function paginate(int $perPage = 10): LengthAwarePaginator;
    public function find(int $id):Model;
    public function create(array $attributes): Model;
    public function update(array $attributes, Model $model): Model;
    public function delete(Model $model): bool;
}
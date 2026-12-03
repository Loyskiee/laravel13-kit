<?php

namespace App\Repositories;

use App\Enums\TaskStatus;
use App\Models\User;
use App\Repositories\BaseRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface TaskRepositoryInterface extends BaseRepositoryInterface
{
    public function getByPaginatedTask(User $user, array $filters = [], int $perPage= 10): LengthAwarePaginator;

    public function getByStatus(User $user, TaskStatus $status): Collection;

    
}
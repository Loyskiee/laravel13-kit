<?php

namespace App\Repositories;

use App\Enums\TaskStatus;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use App\Repositories\TaskRepositoryInterface;

class TaskRepository extends BaseRepository implements TaskRepositoryInterface
{

    public function __construct(Model $model)
    {
         parent::__construct($model);
    }

  
    public function getByPaginatedTask(User $user, array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        return $user->tasks()
        ->when($filters['title'] ?? null, function($query, $title) {
            $query->where('title', 'like',"%{$title}%");
        })
        ->when($filters['status'] ?? null, function($query, $status){
            $query->where('status', $status);
        })
        ->latest()
        ->paginate($perPage)
        ->withQueryString();
    }

  
    public function getByStatus(User $user, TaskStatus $status): Collection
    {
        return $user->tasks()
        ->where('status', $status->value)
        ->get();

    }
}

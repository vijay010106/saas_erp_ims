<?php

namespace App\Modules\SuperAdmin\Repositories;

use App\Core\Repositories\BaseRepository;
use App\Models\Plan;

class PlanRepository extends BaseRepository
{
    public function __construct(Plan $model)
    {
        parent::__construct($model);
    }

    public function getModel(): Plan
    {
        return $this->model;
    }

    public function getAllPaginated(int $perPage = 15): \Illuminate\Pagination\LengthAwarePaginator
    {
        return $this->model->newQuery()
            ->withCount('schools')
            ->latest()
            ->paginate($perPage);
    }
    
    public function getActivePlans()
    {
        return $this->model->where('status', 'active')->get();
    }
}

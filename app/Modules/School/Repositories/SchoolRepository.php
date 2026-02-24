<?php

namespace App\Modules\School\Repositories;

use App\Core\Repositories\BaseRepository;
use App\Models\School;

class SchoolRepository extends BaseRepository
{
    public function __construct(School $model)
    {
        parent::__construct($model);
    }

    /**
     * Get paginated and filtered schools for SuperAdmin.
     */
    public function getFilteredSchools(array $filters = [], int $perPage = 15)
    {
        $query = $this->model->newQuery()->with('plan');

        if (!empty($filters['search'])) {
            $query->where(function ($q) use ($filters) {
                $q->where('name', 'like', '%' . $filters['search'] . '%')
                  ->orWhere('udise_code', 'like', '%' . $filters['search'] . '%')
                  ->orWhere('slug', 'like', '%' . $filters['search'] . '%');
            });
        }

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['plan_id'])) {
            $query->where('plan_id', $filters['plan_id']);
        }

        // We can add State/City filtering if we query the JSON address block, e.g., JSON_EXTRACT or whereJsonContains
        if (!empty($filters['state'])) {
            $query->where('address->state', $filters['state']);
        }

        if (!empty($filters['city'])) {
            $query->where('address->city', $filters['city']);
        }

        return $query->latest()->paginate($perPage);
    }
}

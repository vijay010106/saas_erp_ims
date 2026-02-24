<?php

namespace App\Modules\SuperAdmin\Repositories;

use App\Core\Repositories\BaseRepository;
use App\Models\Module;
use App\Models\School;

class ModuleRepository extends BaseRepository
{
    public function __construct(Module $model)
    {
        parent::__construct($model);
    }

    public function getAllPaginated(int $perPage = 15): \Illuminate\Pagination\LengthAwarePaginator
    {
        return $this->model->newQuery()
            ->withCount('schools')
            ->orderBy('name')
            ->paginate($perPage);
    }

    public function syncSchoolModules(School $school, array $moduleIds): void
    {
        $school->modules()->sync($moduleIds);
    }
}

<?php

namespace App\Modules\SuperAdmin\Services;

use App\Core\Services\BaseService;
use App\Modules\SuperAdmin\Repositories\PlanRepository;

class PlanService extends BaseService
{
    public function __construct(PlanRepository $repository)
    {
        parent::__construct($repository);
    }
}

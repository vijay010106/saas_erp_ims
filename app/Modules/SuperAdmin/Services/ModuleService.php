<?php

namespace App\Modules\SuperAdmin\Services;

use App\Core\Services\BaseService;
use App\Modules\SuperAdmin\Repositories\ModuleRepository;

class ModuleService extends BaseService
{
    public function __construct(ModuleRepository $repository)
    {
        parent::__construct($repository);
    }
}

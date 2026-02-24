<?php

namespace App\Modules\Student\Application\Services;

use App\Core\Services\BaseService;
use App\Modules\Student\Infrastructure\Repositories\ParentRepository;

class ParentService extends BaseService
{
    public function __construct(ParentRepository $repository)
    {
        parent::__construct($repository);
    }
}

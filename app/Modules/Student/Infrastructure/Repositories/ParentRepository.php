<?php

namespace App\Modules\Student\Infrastructure\Repositories;

use App\Core\Repositories\BaseRepository;
use App\Models\SchoolParent;

class ParentRepository extends BaseRepository
{
    public function __construct(SchoolParent $model)
    {
        parent::__construct($model);
    }
}

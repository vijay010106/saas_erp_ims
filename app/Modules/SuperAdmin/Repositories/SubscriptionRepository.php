<?php

namespace App\Modules\SuperAdmin\Repositories;

use App\Core\Repositories\BaseRepository;
use App\Models\Subscription;

class SubscriptionRepository extends BaseRepository
{
    public function __construct(Subscription $model)
    {
        parent::__construct($model);
    }
}

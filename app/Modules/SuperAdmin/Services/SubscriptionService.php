<?php

namespace App\Modules\SuperAdmin\Services;

use App\Core\Services\BaseService;
use App\Modules\SuperAdmin\Repositories\SubscriptionRepository;

class SubscriptionService extends BaseService
{
    public function __construct(SubscriptionRepository $repository)
    {
        parent::__construct($repository);
    }
}

<?php

namespace App\Modules\Fees\Repositories;

use App\Core\Repositories\BaseRepository;
use App\Models\FeePayment;

class PaymentRepository extends BaseRepository
{
    public function __construct(FeePayment $model)
    {
        parent::__construct($model);
    }

    public function getLatestReceiptNumber()
    {
        return $this->model->latest()->first()?->receipt_number;
    }
}

<?php

namespace App\Modules\SuperAdmin\Repositories;

use App\Core\Repositories\BaseRepository;
use App\Models\Coupon;
use Illuminate\Pagination\LengthAwarePaginator;

class CouponRepository extends BaseRepository
{
    public function __construct(Coupon $model)
    {
        parent::__construct($model);
    }

    public function getAllPaginated(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = $this->model->newQuery();

        if (!empty($filters['search'])) {
            $query->where('code', 'LIKE', '%' . $filters['search'] . '%');
        }

        if (!empty($filters['type'])) {
            $query->where('type', $filters['type']);
        }

        return $query->latest()->paginate($perPage);
    }

    public function findByCode(string $code): ?Coupon
    {
        return $this->model->where('code', strtoupper($code))->first();
    }
}

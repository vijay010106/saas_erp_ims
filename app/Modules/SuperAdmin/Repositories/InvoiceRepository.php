<?php

namespace App\Modules\SuperAdmin\Repositories;

use App\Core\Repositories\BaseRepository;
use App\Models\Invoice;
use Illuminate\Pagination\LengthAwarePaginator;

class InvoiceRepository extends BaseRepository
{
    public function __construct(Invoice $model)
    {
        parent::__construct($model);
    }

    public function getAllPaginated(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = $this->model->newQuery()->with(['school', 'subscription', 'coupon']);

        if (!empty($filters['search'])) {
            $query->where('invoice_number', 'LIKE', '%' . $filters['search'] . '%')
                  ->orWhereHas('school', function ($q) use ($filters) {
                      $q->where('name', 'LIKE', '%' . $filters['search'] . '%');
                  });
        }

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        return $query->latest()->paginate($perPage);
    }

    public function generateInvoiceNumber(): string
    {
        $prefix = 'INV-';
        $latestInvoice = $this->model->latest('id')->first();
        
        if (!$latestInvoice) {
            return $prefix . '000001';
        }

        // Extremely basic auto-increment logic, usually you do this more robustly
        $number = (int) str_replace($prefix, '', $latestInvoice->invoice_number);
        return $prefix . str_pad($number + 1, 6, '0', STR_PAD_LEFT);
    }
}

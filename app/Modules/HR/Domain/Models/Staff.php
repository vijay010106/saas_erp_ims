<?php

namespace App\Modules\HR\Domain\Models;

use App\Traits\HasTenancy;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Staff extends Model
{
    use HasFactory, HasUuids, SoftDeletes, HasTenancy;

    protected $table = 'staff';

    protected $fillable = [
        'school_id', 'user_id', 'employee_id',
        'first_name', 'last_name', 'email', 'phone', 'photo',
        'designation', 'department', 'qualification',
        'gender', 'date_of_birth', 'joining_date', 'leaving_date',
        'employment_type', 'basic_salary',
        'bank_name', 'bank_account_no', 'ifsc_code', 'pan_no', 'aadhar_no',
        'address', 'emergency_contact_name', 'emergency_contact_phone',
        'blood_group', 'status', 'notes',
    ];

    protected $casts = [
        'joining_date'   => 'date',
        'leaving_date'   => 'date',
        'date_of_birth'  => 'date',
        'basic_salary'   => 'decimal:2',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(\App\Models\User::class);
    }

    public function salaries(): HasMany
    {
        return $this->hasMany(StaffSalary::class);
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(StaffAttendance::class);
    }

    public function leaves(): HasMany
    {
        return $this->hasMany(StaffLeave::class);
    }

    public function salaryStructures(): HasMany
    {
        return $this->hasMany(SalaryStructure::class);
    }

    public function performanceReviews(): HasMany
    {
        return $this->hasMany(PerformanceReview::class);
    }

    public function getFullNameAttribute(): string
    {
        return $this->first_name . ' ' . $this->last_name;
    }
}

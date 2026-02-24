<?php

namespace App\Models;

use App\Traits\HasTenancy;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Student extends Model
{
    use HasFactory, HasUuids, SoftDeletes, HasTenancy, \App\Traits\LogsActivity;

    protected $fillable = [
        'school_id',
        'parent_id',
        'class_id',
        'section_id',
        'academic_year_id',
        'admission_number',
        'roll_number',
        'first_name',
        'last_name',
        'gender',
        'dob',
        'email',
        'phone',
        'address',
        'admission_date',
        'student_photo',
        'religion',
        'category',
        'blood_group',
        'adhaar_no',
        'emergency_contact',
        'nationality',
        'mother_tongue',
        // UDISE
        'udise_code',
        'disability',
        // Previous School
        'prev_school_name',
        'prev_school_class',
        'tc_number',
        'tc_date',
        // Medical
        'medical_condition',
        'allergies',
        'doctor_name',
        'doctor_phone',
        'status',
    ];


    protected $casts = [
        'dob' => 'date',
        'admission_date' => 'date',
    ];

    public function parent(): BelongsTo
    {
        return $this->belongsTo(SchoolParent::class, 'parent_id');
    }

    public function schoolClass(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    public function section(): BelongsTo
    {
        return $this->belongsTo(Section::class);
    }

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function documents(): HasMany
    {
        return $this->hasMany(StudentDocument::class);
    }

    public function promotions(): HasMany
    {
        return $this->hasMany(StudentPromotion::class);
    }
}

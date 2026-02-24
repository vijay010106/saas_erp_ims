<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class AttendanceLog extends Model
{
    use HasUuids;

    protected $fillable = [
        'school_id', 'student_id', 'device_id',
        'source', 'raw_data', 'scanned_at', 'processed',
    ];

    protected $casts = [
        'scanned_at' => 'datetime',
        'processed'  => 'boolean',
    ];
}

<?php

namespace App\Modules\Events\Models;

use App\Traits\HasTenancy;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EventPhoto extends Model
{
    use HasUuids, HasTenancy;

    protected $table = 'event_photos';

    protected $fillable = [
        'school_id', 'event_id', 'album_name',
        'file_path', 'file_name', 'file_type', 'file_size',
        'caption', 'is_cover', 'sort_order', 'uploaded_by',
    ];

    protected $casts = [
        'is_cover' => 'boolean',
    ];

    public function event(): BelongsTo
    {
        return $this->belongsTo(SchoolEvent::class, 'event_id');
    }

    public function getUrlAttribute(): string
    {
        return asset('storage/' . $this->file_path);
    }

    public function getFileSizeHumanAttribute(): string
    {
        $size = $this->file_size;
        if ($size < 1024)    return $size . ' B';
        if ($size < 1048576) return round($size / 1024, 1) . ' KB';
        return round($size / 1048576, 1) . ' MB';
    }
}

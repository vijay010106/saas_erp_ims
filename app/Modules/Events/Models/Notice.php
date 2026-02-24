<?php

namespace App\Modules\Events\Models;

use App\Traits\HasTenancy;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Notice extends Model
{
    use HasUuids, SoftDeletes, HasTenancy;

    protected $table = 'notices';

    protected $fillable = [
        'school_id', 'title', 'content', 'category', 'priority',
        'published_at', 'expires_at', 'target_audience',
        'is_pinned', 'is_public',
        'attachment_path', 'attachment_name', 'views', 'created_by',
    ];

    protected $casts = [
        'published_at' => 'date',
        'expires_at'   => 'date',
        'is_pinned'    => 'boolean',
        'is_public'    => 'boolean',
    ];

    public function getIsExpiredAttribute(): bool
    {
        return $this->expires_at && now()->gt($this->expires_at);
    }

    public function getPriorityColorAttribute(): string
    {
        return match($this->priority) {
            'urgent' => '#dc3545',
            'high'   => '#fd7e14',
            default  => '#28a745',
        };
    }

    public function getCategoryIconAttribute(): string
    {
        return match($this->category) {
            'academic'   => 'fas fa-graduation-cap',
            'exam'       => 'fas fa-pen-alt',
            'fee'        => 'fas fa-rupee-sign',
            'holiday'    => 'fas fa-umbrella-beach',
            'urgent'     => 'fas fa-exclamation-triangle',
            'circular'   => 'fas fa-scroll',
            default      => 'fas fa-bullhorn',
        };
    }

    public function incrementViews(): void
    {
        $this->increment('views');
    }

    /** Scope: only active (not expired) notices */
    public function scopeActive($query)
    {
        return $query->where(function ($q) {
            $q->whereNull('expires_at')->orWhere('expires_at', '>=', now()->toDateString());
        })->where('published_at', '<=', now()->toDateString());
    }

    public function scopePinned($query)
    {
        return $query->where('is_pinned', true);
    }
}

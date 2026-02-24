<?php

namespace App\Traits;

use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

trait LogsActivity
{
    protected static function bootLogsActivity()
    {
        static::created(function ($model) {
            $model->logEvent('created');
        });

        static::updated(function ($model) {
            $model->logEvent('updated');
        });

        static::deleted(function ($model) {
            $model->logEvent('deleted');
        });
    }

    protected function logEvent(string $event)
    {
        $oldValues = $event === 'updated' ? array_intersect_key($this->getRawOriginal(), $this->getDirty()) : null;
        $newValues = $event === 'updated' ? $this->getDirty() : ($event === 'created' ? $this->toArray() : null);

        AuditLog::create([
            'school_id' => $this->school_id ?? (Auth::check() ? Auth::user()->school_id : null),
            'user_id' => Auth::id(),
            'event' => $event,
            'auditable_type' => get_class($this),
            'auditable_id' => $this->id,
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'url' => Request::fullUrl(),
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
        ]);
    }
}

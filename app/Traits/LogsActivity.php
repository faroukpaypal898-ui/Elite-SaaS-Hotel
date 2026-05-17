<?php

namespace App\Traits;

use App\Models\ActivityLog;

trait LogsActivity
{
    /**
     * Log a specific action with optional subject and properties.
     */
    protected function logAction(string $action, $subject = null, array $properties = [])
    {
        return ActivityLog::create([
            'user_id'      => auth()->id(),
            'hotel_id'     => session('hotel_id') ?? (auth()->user()?->hotel_id), // Detect from session or user
            'action'       => $action,
            'subject_type' => $subject ? get_class($subject) : null,
            'subject_id'   => $subject?->getKey(),
            'properties'   => $properties,
            'ip_address'   => request()->ip(),
            'user_agent'   => request()->userAgent(),
        ]);
    }
}

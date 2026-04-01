<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\Archive;
use App\Models\User;
use Illuminate\Http\Request;

class ActivityLogService
{
    /**
     * Log an activity.
     */
    public static function log(
        User $user,
        string $action,
        ?Archive $archive = null,
        ?string $description = null,
        ?Request $request = null
    ): ActivityLog {
        $request = $request ?? request();

        return ActivityLog::create([
            'user_id' => $user->id,
            'archive_id' => $archive?->id,
            'action' => $action,
            'description' => $description,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'created_at' => now(),
        ]);
    }
}

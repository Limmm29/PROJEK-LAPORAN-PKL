<?php

namespace App\Support;

use App\Models\UserActivity;
use Illuminate\Support\Facades\Auth;

class ActivityLogger
{
    public static function log(
        string $activityType,
        string $description,
        ?string $subjectType = null,
        ?int $subjectId = null,
        array $metadata = []
    ): void {
        UserActivity::create([
            'user_id' => Auth::id(),
            'activity_type' => $activityType,
            'description' => $description,
            'subject_type' => $subjectType,
            'subject_id' => $subjectId,
            'metadata' => $metadata,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'created_at' => now(),
        ]);
    }
}

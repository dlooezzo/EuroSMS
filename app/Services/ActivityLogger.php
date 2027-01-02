<?php

namespace App\Services;

use App\Models\ActivityLog;

class ActivityLogger
{
    public function log(string $action, ?string $subjectType = null, ?int $subjectId = null, array $context = []): void
    {
        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => $action,
            'subject_type' => $subjectType,
            'subject_id' => $subjectId,
            'context' => $context,
        ]);
    }
}

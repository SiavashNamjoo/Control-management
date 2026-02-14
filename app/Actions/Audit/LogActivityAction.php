<?php

namespace App\Actions\Audit;

use App\Models\ActivityLog;
use App\Models\User;

class LogActivityAction
{
    public function execute(User $user, string $action, ?string $route = null): ActivityLog
    {
        return ActivityLog::query()->create([
            'user_id' => $user->id,
            'action' => $action,
            'route' => $route,
        ]);
    }
}

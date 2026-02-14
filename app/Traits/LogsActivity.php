<?php

namespace App\Traits;

use App\Actions\Audit\LogActivityAction;

trait LogsActivity
{
    protected static function bootLogsActivity(): void
    {
        // Activity logging on model events
    }
}

<?php

namespace App\Console\Commands;

use App\Models\ActivityLog;
use Illuminate\Console\Command;

class CleanOldLogsCommand extends Command
{
    protected $signature = 'logs:clean {--days=90}';

    protected $description = 'Clean old activity logs';

    public function handle(): int
    {
        $days = (int) $this->option('days');
        $cutoff = now()->subDays($days);

        $deleted = ActivityLog::where('created_at', '<', $cutoff)->delete();

        $this->info("Deleted {$deleted} old log entries.");
        return self::SUCCESS;
    }
}

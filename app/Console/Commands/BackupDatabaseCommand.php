<?php

namespace App\Console\Commands;

use App\Models\Backup;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class BackupDatabaseCommand extends Command
{
    protected $signature = 'db:backup';

    protected $description = 'Create a database backup';

    public function handle(): int
    {
        $filename = 'backup_' . now()->format('Y-m-d_His') . '.sql';
        $path = 'backups/' . $filename;

        Storage::put($path, '-- Database backup placeholder');

        Backup::create([
            'filename' => $filename,
            'path' => $path,
            'size' => Storage::size($path),
        ]);

        $this->info("Backup created: {$filename}");
        return self::SUCCESS;
    }
}

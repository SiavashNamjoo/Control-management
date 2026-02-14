<?php

namespace App\Services;

use App\Models\Backup;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class BackupService
{
    public function all(): Collection
    {
        return Backup::latest()->get();
    }

    public function create(): Backup
    {
        $filename = 'backup_' . now()->format('Y-m-d_His') . '.sql';
        $path = 'backups/' . $filename;

        // Placeholder - actual backup logic would use mysqldump or similar
        Storage::put($path, '-- Database backup placeholder');

        return Backup::create([
            'filename' => $filename,
            'path' => $path,
            'size' => Storage::size($path),
        ]);
    }

    public function delete(Backup $backup): bool
    {
        Storage::delete($backup->path);
        return $backup->delete();
    }
}

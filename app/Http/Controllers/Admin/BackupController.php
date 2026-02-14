<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Backup;
use App\Services\BackupService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class BackupController extends Controller
{
    public function __construct(
        protected BackupService $backupService
    ) {}

    public function index(): View
    {
        $backups = $this->backupService->all();
        return view('admin.backups.index', compact('backups'));
    }

    public function store(): RedirectResponse
    {
        $this->backupService->create();
        return redirect()->route('admin.backups.index')->with('success', __('admin.backup_created'));
    }

    public function destroy(Backup $backup): RedirectResponse
    {
        $this->backupService->delete($backup);
        return redirect()->route('admin.backups.index')->with('success', __('admin.backup_deleted'));
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ActivityLogService;
use Illuminate\View\View;

class ActivityLogController extends Controller
{
    public function __construct(
        protected ActivityLogService $activityLogService
    ) {}

    public function index(): View
    {
        $logs = $this->activityLogService->paginate(config('admin.paginate', 15));
        return view('admin.activity-logs.index', compact('logs'));
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Permission;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PermissionController extends Controller
{
    public function index(): View
    {
        $permissions = Permission::with('roles')->get();
        return view('admin.permissions.index', compact('permissions'));
    }

    public function update(): RedirectResponse
    {
        // Permission sync logic - placeholder
        return redirect()->route('admin.permissions.index')->with('success', __('admin.permissions_updated'));
    }
}

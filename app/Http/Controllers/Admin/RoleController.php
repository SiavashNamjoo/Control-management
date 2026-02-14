<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Role\StoreRoleRequest;
use App\Models\Permission;
use App\Models\Role;
use App\Services\RoleService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RoleController extends Controller
{
    public function __construct(
        protected RoleService $roleService
    ) {}

    public function index(): View
    {
        $roles = $this->roleService->paginate(config('admin.paginate', 15));
        return view('admin.roles.index', compact('roles'));
    }

    public function create(): View
    {
        $permissions = Permission::all();
        return view('admin.roles.create', compact('permissions'));
    }

    public function store(StoreRoleRequest $request): RedirectResponse
    {
        $this->roleService->create($request->validated());
        return redirect()->route('admin.roles.index')->with('success', __('admin.role_created'));
    }

    public function edit(Role $role): View
    {
        $permissions = Permission::all();
        return view('admin.roles.edit', compact('role', 'permissions'));
    }

    public function update(StoreRoleRequest $request, Role $role): RedirectResponse
    {
        $this->roleService->update($role, $request->validated());
        return redirect()->route('admin.roles.index')->with('success', __('admin.role_updated'));
    }

    public function destroy(Role $role): RedirectResponse
    {
        $this->roleService->delete($role);
        return redirect()->route('admin.roles.index')->with('success', __('admin.role_deleted'));
    }
}

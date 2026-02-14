<?php

namespace App\Services;

use App\Models\Role;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class RoleService
{
    public function all(): Collection
    {
        return Role::with('permissions')->get();
    }

    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return Role::with('permissions')->paginate($perPage);
    }

    public function find(int $id): ?Role
    {
        return Role::with('permissions')->find($id);
    }

    public function create(array $data): Role
    {
        $role = Role::create($data);
        if (! empty($data['permissions'])) {
            $role->permissions()->sync($data['permissions']);
        }
        return $role;
    }

    public function update(Role $role, array $data): Role
    {
        $role->update($data);
        if (isset($data['permissions'])) {
            $role->permissions()->sync($data['permissions']);
        }
        return $role->fresh();
    }

    public function delete(Role $role): bool
    {
        return $role->delete();
    }
}

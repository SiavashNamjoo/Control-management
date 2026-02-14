<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        Role::query()->updateOrCreate(
            ['slug' => 'admin'],
            ['name' => 'Admin', 'description' => 'Administrator with full access']
        );

        Role::query()->updateOrCreate(
            ['slug' => 'editor'],
            ['name' => 'Editor', 'description' => 'Editor with limited access']
        );

        Role::query()->updateOrCreate(
            ['slug' => 'viewer'],
            ['name' => 'Viewer', 'description' => 'View-only access']
        );
    }
}

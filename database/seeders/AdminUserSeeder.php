<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'status' => 'active',
            ]
        );

        $adminRole = Role::query()->where('slug', 'admin')->first();
        if ($adminRole && ! $admin->roles->contains($adminRole)) {
            $admin->roles()->attach($adminRole);
        }
    }
}

<?php

namespace App\Actions\Admin;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

class CreateUserAction
{
    public function execute(array $data): User
    {
        $data['password'] = Hash::make($data['password']);

        return User::query()->create($data);
    }
}

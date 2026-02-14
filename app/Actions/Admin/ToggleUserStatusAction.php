<?php

namespace App\Actions\Admin;

use App\Enums\UserStatus;
use App\Models\User;

class ToggleUserStatusAction
{
    public function execute(User $user): User
    {
        $user->update([
            'status' => $user->status === UserStatus::Active
                ? UserStatus::Inactive
                : UserStatus::Active,
        ]);

        return $user->fresh();
    }
}

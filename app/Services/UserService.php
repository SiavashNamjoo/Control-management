<?php

namespace App\Services;

use App\Actions\Admin\CreateUserAction;
use App\Actions\Admin\UpdateUserAction;
use App\Actions\Admin\ToggleUserStatusAction;
use App\Models\User;
use App\Repositories\Contracts\UserRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class UserService
{
    public function __construct(
        protected UserRepositoryInterface $userRepository,
        protected CreateUserAction $createUserAction,
        protected UpdateUserAction $updateUserAction,
        protected ToggleUserStatusAction $toggleUserStatusAction
    ) {}

    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return $this->userRepository->paginate($perPage);
    }

    public function find(int $id): ?User
    {
        return $this->userRepository->find($id);
    }

    public function create(array $data): User
    {
        return $this->createUserAction->execute($data);
    }

    public function update(User $user, array $data): User
    {
        return $this->updateUserAction->execute($user, $data);
    }

    public function toggleStatus(User $user): User
    {
        return $this->toggleUserStatusAction->execute($user);
    }

    public function delete(User $user): bool
    {
        return $this->userRepository->delete($user);
    }
}

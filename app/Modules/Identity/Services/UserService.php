<?php

namespace App\Modules\Identity\Services;

use App\Models\Role;
use App\Models\User;
use App\Modules\Identity\Contracts\UserRepositoryInterface;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserService
{
    public function __construct(
        protected UserRepositoryInterface $userRepository
    ) {}

    public function getPaginatedUsers(int $perPage = 15): LengthAwarePaginator
    {
        return $this->userRepository->paginateWithRoles($perPage);
    }

    public function createUser(array $data, User $actor): User
    {
        $this->assertAssignableRoles($data['roles'] ?? [], $actor);

        /** @var User $user */
        $user = $this->userRepository->create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        if (! empty($data['roles'])) {
            $user->roles()->sync($data['roles']);
        }

        return $user;
    }

    public function updateUser(User $user, array $data, User $actor): User
    {
        $this->assertCanManageTarget($user, $actor);
        $this->assertAssignableRoles($data['roles'] ?? [], $actor);

        if ($user->is($actor) && ! $actor->hasRole('superadmin')) {
            $currentRoleIds = $user->roles()->pluck('roles.id')->map(fn ($id) => (int) $id)->all();
            $requestedRoleIds = array_map('intval', $data['roles'] ?? []);
            sort($currentRoleIds);
            sort($requestedRoleIds);

            if ($currentRoleIds !== $requestedRoleIds) {
                throw new AuthorizationException('You cannot change your own roles.');
            }
        }

        $updateData = [
            'name' => $data['name'],
            'email' => $data['email'],
        ];

        if (! empty($data['password'])) {
            $updateData['password'] = Hash::make($data['password']);
        }

        $user->update($updateData);

        if (isset($data['roles'])) {
            $user->roles()->sync($data['roles']);
        }

        return $user;
    }

    public function deleteUser(User $user, User $actor): bool
    {
        if ($user->is($actor)) {
            return false;
        }

        $this->assertCanManageTarget($user, $actor);

        return DB::transaction(function () use ($user): bool {
            if ($user->roles()->where('name', 'superadmin')->exists()) {
                Role::query()->where('name', 'superadmin')->lockForUpdate()->first();
                $superadminCount = User::query()
                    ->whereHas('roles', fn ($query) => $query->where('name', 'superadmin'))
                    ->count();

                if ($superadminCount <= 1) {
                    return false;
                }
            }

            return $this->userRepository->delete($user->id);
        });
    }

    private function assertAssignableRoles(array $roleIds, User $actor): void
    {
        if ($actor->hasRole('superadmin')) {
            return;
        }

        $roleIds = array_values(array_unique(array_map('intval', $roleIds)));
        $allowedCount = Role::query()
            ->whereIn('id', $roleIds)
            ->where('name', '!=', 'superadmin')
            ->whereDoesntHave('permissions', fn ($query) => $query->whereIn('name', ['manage_users', 'manage_roles']))
            ->count();

        if ($allowedCount !== count($roleIds)) {
            throw new AuthorizationException('You cannot assign privileged roles.');
        }
    }

    private function assertCanManageTarget(User $target, User $actor): void
    {
        if ($actor->hasRole('superadmin')) {
            return;
        }

        $isPrivileged = $target->roles()
            ->where(function ($query) {
                $query->where('name', 'superadmin')
                    ->orWhereHas('permissions', fn ($query) => $query->whereIn('name', ['manage_users', 'manage_roles']));
            })
            ->exists();

        if ($isPrivileged) {
            throw new AuthorizationException('You cannot manage privileged accounts.');
        }
    }
}

<?php

namespace App\Modules\Identity\Services;

use App\Models\Role;
use App\Models\User;
use App\Modules\Identity\Contracts\UserRepositoryInterface;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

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
        $roleIds = $data['roles'] ?? [];
        $this->assertCanAssignRoles($actor, $roleIds);

        return DB::transaction(function () use ($data, $roleIds): User {
            /** @var User $user */
            $user = $this->userRepository->create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
            ]);

            if (! empty($roleIds)) {
                $user->roles()->sync($roleIds);
            }

            return $user;
        });
    }

    public function updateUser(User $user, array $data, User $actor): User
    {
        return DB::transaction(function () use ($user, $data, $actor): User {
            $this->ensureCanManageTarget($actor, $user);

            if (isset($data['roles'])) {
                $this->assertCanAssignRoles($actor, $data['roles']);
                $this->assertSelfRoleUnchanged($actor, $user, $data['roles']);
                $this->assertLastSuperadminRetainsRole($user, $data['roles']);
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
        });
    }

    public function deleteUser(User $user, User $actor): bool
    {
        if ($user->is($actor)) {
            return false;
        }

        return DB::transaction(function () use ($user, $actor): bool {
            $superadminRole = Role::query()
                ->where('name', 'superadmin')
                ->lockForUpdate()
                ->first();
            $targetIsSuperadmin = $superadminRole
                && $user->roles()->where('roles.id', $superadminRole->id)->exists();

            $this->ensureTargetRoleAccess($actor, $user, $targetIsSuperadmin);

            if ($targetIsSuperadmin && $superadminRole->users()->count() <= 1) {
                return false;
            }

            return $this->userRepository->delete($user->id);
        });
    }

    private function assertCanAssignRoles(User $actor, array $roleIds): void
    {
        if ($this->userHasRole($actor, 'superadmin') || empty($roleIds)) {
            return;
        }

        $containsProtectedRole = Role::query()
            ->whereIn('id', array_map('intval', $roleIds))
            ->where(function (Builder $query): void {
                $query
                    ->where('name', 'superadmin')
                    ->orWhereHas('permissions', function (Builder $permissionQuery): void {
                        $permissionQuery->where('name', 'manage_users');
                    });
            })
            ->exists();

        if ($containsProtectedRole) {
            throw ValidationException::withMessages([
                'roles' => 'Hanya superadmin yang dapat memberikan role superadmin atau role dengan izin manajemen pengguna.',
            ]);
        }
    }

    private function assertSelfRoleUnchanged(User $actor, User $user, array $roleIds): void
    {
        if (! $actor->is($user) || $this->userHasRole($actor, 'superadmin')) {
            return;
        }

        $submittedRoleIds = array_map('intval', $roleIds);
        $currentRoleIds = array_map('intval', $user->roles()->pluck('roles.id')->all());
        sort($submittedRoleIds);
        sort($currentRoleIds);

        if ($submittedRoleIds !== $currentRoleIds) {
            throw ValidationException::withMessages([
                'roles' => 'Anda tidak dapat mengubah role akun sendiri.',
            ]);
        }
    }

    private function assertLastSuperadminRetainsRole(User $user, array $roleIds): void
    {
        $superadminRole = Role::query()
            ->where('name', 'superadmin')
            ->lockForUpdate()
            ->first();

        if (! $superadminRole) {
            return;
        }

        $currentlySuperadmin = $user->roles()
            ->where('roles.id', $superadminRole->id)
            ->exists();
        $willRemainSuperadmin = in_array((int) $superadminRole->id, array_map('intval', $roleIds), true);

        if ($currentlySuperadmin && ! $willRemainSuperadmin && $superadminRole->users()->count() <= 1) {
            throw ValidationException::withMessages([
                'roles' => 'Superadmin terakhir tidak dapat kehilangan role superadmin.',
            ]);
        }
    }

    private function ensureCanManageTarget(User $actor, User $target): void
    {
        $this->ensureTargetRoleAccess(
            $actor,
            $target,
            $this->userHasRole($target, 'superadmin')
        );
    }

    private function ensureTargetRoleAccess(User $actor, User $target, bool $targetIsSuperadmin): void
    {
        if (! $this->userHasRole($actor, 'superadmin') && $targetIsSuperadmin) {
            throw new AuthorizationException('Hanya superadmin yang dapat mengelola akun superadmin.');
        }
    }

    private function userHasRole(User $user, string $roleName): bool
    {
        return $user->roles()->where('roles.name', $roleName)->exists();
    }
}

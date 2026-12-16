<?php

namespace App\Modules\Identity\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use App\Modules\Identity\Requests\StoreUserRequest;
use App\Modules\Identity\Requests\UpdateUserRequest;
use App\Modules\Identity\Services\UserService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class AdminUserController extends Controller
{
    public function __construct(
        protected UserService $userService
    ) {}

    public function index()
    {
        $users = $this->userService->getPaginatedUsers(15);

        return view('admin.identity.users.index', compact('users'));
    }

    public function create()
    {
        $actor = auth()->user();
        abort_unless($actor instanceof User, 403);

        $roles = $this->getAssignableRoles($actor);

        return view('admin.identity.users.create', compact('roles'));
    }

    public function store(StoreUserRequest $request)
    {
        $actor = $request->user();
        abort_unless($actor instanceof User, 403);

        $user = $this->userService->createUser($request->validated(), $actor);

        return redirect()->route('admin.users.index')->with('success', "Akun petugas {$user->name} berhasil ditambahkan.");
    }

    public function edit(User $user)
    {
        $actor = auth()->user();
        abort_unless($actor instanceof User, 403);
        $this->ensureCanManageTarget($actor, $user);

        $roles = $this->getAssignableRoles($actor);
        $userRoleIds = $user->roles->pluck('id')->toArray();

        return view('admin.identity.users.edit', compact('user', 'roles', 'userRoleIds'));
    }

    public function update(UpdateUserRequest $request, User $user)
    {
        $actor = $request->user();
        abort_unless($actor instanceof User, 403);

        $this->userService->updateUser($user, $request->validated(), $actor);

        return redirect()->route('admin.users.index')->with('success', "Data akun {$user->name} berhasil diperbarui.");
    }

    public function destroy(User $user)
    {
        $actor = auth()->user();
        abort_unless($actor instanceof User, 403);
        $this->ensureCanManageTarget($actor, $user);

        $deleted = $this->userService->deleteUser($user, $actor);

        if (! $deleted) {
            $message = $user->is($actor)
                ? 'Anda tidak dapat menghapus akun Anda sendiri.'
                : 'Akun superadmin terakhir tidak dapat dihapus.';

            return back()->with('error', $message);
        }

        return redirect()->route('admin.users.index')->with('success', 'Akun petugas berhasil dihapus.');
    }

    private function getAssignableRoles(User $actor): Collection
    {
        $query = Role::query();

        if (! $actor->hasRole('superadmin')) {
            $query
                ->where('name', '!=', 'superadmin')
                ->whereDoesntHave('permissions', function (Builder $query): void {
                    $query->where('name', 'manage_users');
                });
        }

        return $query->get();
    }

    private function ensureCanManageTarget(User $actor, User $target): void
    {
        $actorIsSuperadmin = $actor->roles()->where('roles.name', 'superadmin')->exists();
        $targetIsSuperadmin = $target->roles()->where('roles.name', 'superadmin')->exists();

        abort_if(! $actorIsSuperadmin && $targetIsSuperadmin, 403);
    }
}

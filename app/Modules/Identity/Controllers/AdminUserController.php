<?php

namespace App\Modules\Identity\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use App\Modules\Identity\Requests\StoreUserRequest;
use App\Modules\Identity\Requests\UpdateUserRequest;
use App\Modules\Identity\Services\UserService;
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

        $roles = $this->assignableRoles($actor);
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
        $this->ensureManageableTarget($user, $actor);

        $roles = $this->assignableRoles($actor);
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

        $deleted = $this->userService->deleteUser($user, $actor);

        if (! $deleted) {
            return back()->with('error', 'Akun ini tidak dapat dihapus. Akun sendiri dan superadmin terakhir harus tetap aktif.');
        }

        return redirect()->route('admin.users.index')->with('success', 'Akun petugas berhasil dihapus.');
    }

    private function assignableRoles(User $actor): Collection
    {
        return Role::query()
            ->when(
                ! $actor->hasRole('superadmin'),
                fn ($query) => $query
                    ->where('name', '!=', 'superadmin')
                    ->whereDoesntHave('permissions', fn ($query) => $query->whereIn('name', ['manage_users', 'manage_roles']))
            )
            ->get();
    }

    private function ensureManageableTarget(User $target, User $actor): void
    {
        if ($actor->hasRole('superadmin')) {
            return;
        }

        abort_if(
            $target->roles()
                ->where(function ($query) {
                    $query->where('name', 'superadmin')
                        ->orWhereHas('permissions', fn ($query) => $query->whereIn('name', ['manage_users', 'manage_roles']));
                })
                ->exists(),
            403
        );
    }
}

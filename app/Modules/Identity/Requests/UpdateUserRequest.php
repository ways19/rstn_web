<?php

namespace App\Modules\Identity\Requests;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        $actor = $this->user();
        if (! $actor?->can('manage_users')) {
            return false;
        }

        if ($actor->hasRole('superadmin')) {
            return true;
        }

        $target = $this->route('user');
        if (! $target instanceof User) {
            $target = User::find($target);
        }
        if (! $target) {
            return false;
        }

        $isPrivileged = $target->roles()
            ->where(function ($query) {
                $query->where('name', 'superadmin')
                    ->orWhereHas('permissions', fn ($query) => $query->whereIn('name', ['manage_users', 'manage_roles']));
            })
            ->exists();
        if ($isPrivileged) {
            return false;
        }

        if ($target->is($actor)) {
            $requestedRoleIds = $this->input('roles');
            if (! is_array($requestedRoleIds)) {
                return false;
            }

            $requestedRoleIds = array_map('intval', $requestedRoleIds);
            sort($requestedRoleIds);
            $currentRoleIds = $target->roles()->pluck('roles.id')->map(fn ($id) => (int) $id)->all();
            sort($currentRoleIds);

            if ($requestedRoleIds !== $currentRoleIds) {
                return false;
            }
        }

        return true;
    }

    public function rules(): array
    {
        $routeUser = $this->route('user');
        $userId = $routeUser instanceof User ? $routeUser->id : $routeUser;
        $allowedRoleIds = $this->user()->hasRole('superadmin')
            ? Role::query()->pluck('id')->all()
            : Role::query()
                ->where('name', '!=', 'superadmin')
                ->whereDoesntHave('permissions', fn ($query) => $query->whereIn('name', ['manage_users', 'manage_roles']))
                ->pluck('id')
                ->all();

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($userId)],
            'password' => ['nullable', 'string', Password::min(12)->mixedCase()->numbers()->symbols()],
            'roles' => ['required', 'array'],
            'roles.*' => ['integer', Rule::in($allowedRoleIds)],
        ];
    }
}

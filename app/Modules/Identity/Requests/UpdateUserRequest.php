<?php

namespace App\Modules\Identity\Requests;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        $actor = $this->user();
        $targetUser = $this->route('user');

        if (! $actor?->can('manage_users')) {
            return false;
        }

        $actorIsSuperadmin = $actor->roles()->where('roles.name', 'superadmin')->exists();

        return $actorIsSuperadmin
            || ($targetUser instanceof User && ! $targetUser->roles()->where('roles.name', 'superadmin')->exists());
    }

    public function rules(): array
    {
        $userId = $this->route('user')?->id ?? $this->route('user');
        $roleRules = ['integer', 'exists:roles,id'];
        $actor = $this->user();
        $protectedRoleIds = Role::query()
            ->where('name', 'superadmin')
            ->orWhereHas('permissions', function (Builder $query): void {
                $query->where('name', 'manage_users');
            })
            ->pluck('id')
            ->all();

        $actorIsSuperadmin = $actor?->roles()->where('roles.name', 'superadmin')->exists() ?? false;

        if (! $actorIsSuperadmin && $protectedRoleIds !== []) {
            $roleRules[] = Rule::notIn($protectedRoleIds);
        }

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($userId)],
            'password' => ['nullable', 'string', Password::min(12)->mixedCase()->numbers()->symbols()],
            'roles' => ['required', 'array'],
            'roles.*' => $roleRules,
        ];
    }
}

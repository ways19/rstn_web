<?php

namespace App\Modules\Identity\Requests;

use App\Models\Role;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class StoreUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('manage_users') ?? false;
    }

    public function rules(): array
    {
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
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', Password::min(12)->mixedCase()->numbers()->symbols()],
            'roles' => ['required', 'array'],
            'roles.*' => $roleRules,
        ];
    }
}

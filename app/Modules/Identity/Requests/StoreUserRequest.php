<?php

namespace App\Modules\Identity\Requests;

use App\Models\Role;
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
        $allowedRoleIds = $this->user()->hasRole('superadmin')
            ? Role::query()->pluck('id')->all()
            : Role::query()
                ->where('name', '!=', 'superadmin')
                ->whereDoesntHave('permissions', fn ($query) => $query->whereIn('name', ['manage_users', 'manage_roles']))
                ->pluck('id')
                ->all();

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', Password::min(12)->mixedCase()->numbers()->symbols()],
            'roles' => ['required', 'array'],
            'roles.*' => ['integer', Rule::in($allowedRoleIds)],
        ];
    }
}

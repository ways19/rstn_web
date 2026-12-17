<?php

namespace App\Modules\Identity\Services;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AuthService
{
    public function validateCredentials(array $credentials): ?User
    {
        $provider = Auth::guard()->getProvider();
        $user = $provider->retrieveByCredentials($credentials);

        if (! $user instanceof User || ! $provider->validateCredentials($user, $credentials)) {
            return null;
        }

        return $user;
    }

    public function login(User $user, bool $remember = false): void
    {
        Auth::login($user, $remember);
    }

    public function logout(): void
    {
        Auth::logout();
    }
}

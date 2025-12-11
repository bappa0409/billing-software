<?php

namespace App\Providers;

use App\Auth\OracleUser;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Contracts\Auth\UserProvider;

class OracleUserProvider implements UserProvider
{
    public function retrieveById($identifier)
    {
        $user = session('user_data');

        if ($user && $user['USER_NAME'] === $identifier) {
            return new OracleUser($user);
        }

        return null;
    }

    public function retrieveByToken($identifier, $token)
    {
        // Not implemented
        return null;
    }

    public function updateRememberToken(Authenticatable $user, $token)
    {
        // Not implemented
    }

    public function retrieveByCredentials(array $credentials)
    {
        // Not used — we log in via controller
        return null;
    }

    public function validateCredentials(Authenticatable $user, array $credentials)
    {
        // Not used — we handle validation manually
        return false;
    }

    public function rehashPasswordIfRequired(Authenticatable $user, array $credentials, bool $force = false): ?string
    {
        return null;
    }
}

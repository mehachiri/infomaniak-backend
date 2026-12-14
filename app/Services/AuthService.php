<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

/**
 * Account logic: registration, login (token creation) and logout (token revocation).
 */
class AuthService
{
    private const TOKEN_NAME = 'api';

    /**
     * @param  array{name?: string|null, email: string, password: string}  $data
     * @return array{user: User, token: string}
     */
    public function register(array $data): array
    {
        $user = User::create($data); // the password is hashed by the "hashed" cast

        return ['user' => $user, 'token' => $user->createToken(self::TOKEN_NAME)->plainTextToken];
    }

    /**
     * @return array{user: User, token: string}|null null when the credentials are wrong
     */
    public function login(string $email, string $password): ?array
    {
        $user = User::where('email', $email)->first();

        if (! $user || ! Hash::check($password, $user->password)) {
            return null;
        }

        return ['user' => $user, 'token' => $user->createToken(self::TOKEN_NAME)->plainTextToken];
    }

    /**
     * Revoke the token used for the current request (other devices stay logged in).
     */
    public function logout(User $user): void
    {
        $user->currentAccessToken()?->delete();
    }
}

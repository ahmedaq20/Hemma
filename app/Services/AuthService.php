<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthService
{
    public function attempt(array $credentials): User
    {
        $loginCredentials = [
            'username' => $credentials['username'] ?? null,
            'password' => $credentials['password'] ?? null,
        ];

        if (! Auth::attempt($loginCredentials, request()->boolean('remember'))) {
            throw ValidationException::withMessages([
                'username' => __('اسم المستخدم أو كلمة المرور غير صحيحة.'),
            ]);
        }

        if (request()->hasSession()) {
            request()->session()->regenerate();
        }

        return Auth::user();
    }

    public function issueToken(User $user, string $name = 'api-token'): string
    {
        return $user->createToken($name, ['*'], now()->addHours(8))->plainTextToken;
    }
}

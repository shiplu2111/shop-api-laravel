<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthService
{
    /**
     * Register a new customer.
     * Ei method-ti AuthController theke call hoy.
     * * @param array $data
     * @return User
     */
    public function register(array $data): User
    {
        return User::create([
            'name'      => $data['name'],
            'phone'     => $data['phone'],
            'email'     => $data['email'] ?? null,
            'password'  => Hash::make($data['password']),
            'user_type' => 'customer', // Default customer
            'status'    => 'active',
        ]);
    }

    /**
     * Login logic with Email or Phone support.
     * * @param array $data
     * @return array
     */
    public function login(array $data): array
    {
        $loginId = $data['login_id'];

        // Logic to detect if input is Email or Phone
        $field = filter_var($loginId, FILTER_VALIDATE_EMAIL) ? 'email' : 'phone';

        $user = User::where($field, $loginId)->first();

        if (!$user || !Hash::check($data['password'], $user->password)) {
            throw ValidationException::withMessages([
                'login_id' => ['The provided credentials do not match our records.'],
            ]);
        }

        // Banned check
        if ($user->status === 'banned') {
            throw ValidationException::withMessages([
                'login_id' => ['Your account has been banned. Please contact support.'],
            ]);
        }

        return [
            'user'  => $user,
            'token' => $user->createToken('auth_token')->plainTextToken,
        ];
    }
}

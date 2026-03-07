<?php

namespace App\Http\Requests\Api\v1\Auth;

use Illuminate\Foundation\Http\FormRequest;

/**
 * @bodyParam login_id string required User-er registered Email ba Phone number. Example: 01712345678
 * @bodyParam password string required User-er account password. Example: password123
 */
class LoginRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'login_id' => [
                'required',
                'string',
                // Ekhane email/phone check korar dorkar nai,
                // karon amra AuthService-e logic handle korbo.
            ],
            'password' => 'required|string',
        ];
    }

    /**
     * Custom validation messages.
     */
    public function messages(): array
    {
        return [
            'login_id.required' => 'Please provide your email or phone number to login.',
            'password.required' => 'Password is required to access your account.',
        ];
    }
}

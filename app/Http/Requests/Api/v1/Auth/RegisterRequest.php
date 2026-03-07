<?php

namespace App\Http\Requests\Api\v1\Auth;

use Illuminate\Foundation\Http\FormRequest;

/**
 * @bodyParam name string required User-er purno naam. Example: Md Enzamamul Haque
 * @bodyParam phone string required User-er active mobile number (Unique). Example: 01712345678
 * @bodyParam email string User-er email address (Optional, Unique). Example: shiplu@example.com
 * @bodyParam password string required Minimum 8 characters. Example: password123
 * @bodyParam password_confirmation string required Password-er sathe mil thakte hobe. Example: password123
 */
class RegisterRequest extends FormRequest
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
            'name'     => 'required|string|max:255',
            'phone'    => [
                'required',
                'string',
                'unique:users,phone',
                'regex:/^([0-9\s\-\+\(\)]*)$/',
                'min:11'
            ],
            'email'    => 'nullable|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ];
    }

    /**
     * Custom validation messages.
     */
    public function messages(): array
    {
        return [
            'phone.required' => 'Mobile number is mandatory for registration.',
            'phone.unique'   => 'This mobile number is already registered.',
            'phone.regex'    => 'Please provide a valid phone number format.',
            'email.unique'   => 'This email address is already in use.',
            'password.confirmed' => 'Password confirmation does not match.',
        ];
    }
}

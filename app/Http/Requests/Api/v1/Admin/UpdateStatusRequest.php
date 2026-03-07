<?php

namespace App\Http\Requests\Api\v1\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * @bodyParam status string required User-er notun status (active, inactive, banned). Example: banned
 * @bodyParam reason string User-ke keno ban ba inactive kora hoyeche tar karon (Optional). Example: Violation of terms.
 */
class UpdateStatusRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Admin middleware and permissions route-e handle kora hoy, tai ekhane true.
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
            'status' => [
                'required',
                'string',
                // Market Standard: Enum values gula enforce kora
                Rule::in(['active', 'inactive', 'banned']),
            ],
            'reason' => [
                'nullable',
                'string',
                'max:255'
            ],
        ];
    }

    /**
     * Custom validation messages.
     */
    public function messages(): array
    {
        return [
            'status.required' => 'A status is required to perform this update.',
            'status.in'       => 'The provided status is invalid. Allowed: active, inactive, banned.',
        ];
    }
}

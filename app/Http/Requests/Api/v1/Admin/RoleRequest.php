<?php

namespace App\Http\Requests\Api\v1\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * @bodyParam name string required Role-er naam (Unique). Example: Manager
 * @bodyParam permissions array Role-er jonno permissions-er list. Example: ["edit-users", "delete-posts"]
 */
class RoleRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Admin middleware use kora hoyeche tai ekhane true rakha holo
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        // Update korar somoy jeno nijer ID-r jonno unique check block na hoy
        $roleId = $this->route('role');

        return [
            'name' => [
                'required',
                'string',
                'max:50',
                Rule::unique('roles', 'name')->ignore($roleId),
            ],
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,name', // Permission name database-e thakte hobe
        ];
    }

    /**
     * Custom validation messages.
     */
    public function messages(): array
    {
        return [
            'name.unique' => 'This role name already exists in the system.',
            'permissions.*.exists' => 'One or more selected permissions are invalid.',
        ];
    }
}

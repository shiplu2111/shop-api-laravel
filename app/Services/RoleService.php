<?php
namespace App\Services;

use Spatie\Permission\Models\Role;
use Illuminate\Validation\ValidationException;

class RoleService
{
    public function createRole(array $data)
    {
        return Role::create(['name' => $data['name'], 'guard_name' => 'web']);
    }

    public function deleteRole(int $id)
    {
        $role = Role::findOrFail($id);


        if ($role->users()->exists()) {
            throw ValidationException::withMessages([
                'role' => ['Cannot delete role. It is currently assigned to users.']
            ]);
        }

        return $role->delete();
    }
}

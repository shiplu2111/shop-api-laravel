<?php

namespace App\Http\Controllers\Api\v1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\v1\Admin\RoleRequest;
use App\Services\RoleService;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use Spatie\Permission\Models\Role;

/**
 * @group Admin Role Management
 *
 * Admin panel theke system roles (Super Admin, Editor, etc.) create, update ebong delete korar API.
 */
class RoleController extends Controller
{
    use ApiResponseTrait;

    /**
     * RoleController constructor.
     * * @param RoleService $roleService
     */
    public function __construct(protected RoleService $roleService) {}

    /**
     * Display a listing of roles.
     * * System-e thaka shob roles ebong tader permissions dekhabe.
     * @authenticated
     */
    public function index(): JsonResponse
    {
        $roles = Role::with('permissions')->get();
        return $this->successResponse($roles, "Roles fetched successfully");
    }

    /**
     * Store a newly created role.
     * * Notun role toiri kora ebong permission assign korar jonno.
     * @authenticated
     */
    public function store(RoleRequest $request): JsonResponse
    {
        try {
            $role = $this->roleService->createRole($request->validated());
            return $this->successResponse($role, "Role created successfully", 201);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }

    /**
     * Display the specified role.
     * * Specific role ID diye details ebong assigned permissions dekhabe.
     * @urlParam role int required Role ID. Example: 1
     * @authenticated
     */
    public function show(Role $role): JsonResponse
    {
        return $this->successResponse($role->load('permissions'), "Role details fetched");
    }

    /**
     * Update the specified role.
     * * Role-er naam ba permissions list update korar jonno.
     * @urlParam role int required Role ID. Example: 1
     * @authenticated
     */
    public function update(RoleRequest $request, Role $role): JsonResponse
    {
        try {
            $updatedRole = $this->roleService->updateRole($role, $request->validated());
            return $this->successResponse($updatedRole, "Role updated successfully");
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }

    /**
     * Remove the specified role.
     * * System theke role delete kora. Note: Role-e user thakle delete hobe na.
     * @urlParam role int required Role ID. Example: 1
     * @authenticated
     */
    public function destroy(int $id): JsonResponse
    {
        try {
            $this->roleService->deleteRole($id);
            return $this->successResponse(null, "Role deleted successfully");
        } catch (\Exception $e) {
            // Ekhane RoleService theke throw kora logic kaj korbe
            return $this->errorResponse($e->getMessage(), 422);
        }
    }
}

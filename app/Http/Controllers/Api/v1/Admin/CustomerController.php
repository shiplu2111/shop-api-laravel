<?php

namespace App\Http\Controllers\Api\v1\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\UserService;
use App\Http\Requests\Api\v1\Admin\UpdateStatusRequest;
use App\Http\Resources\Api\v1\UserResource;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/**
 * @group Admin Customer Management
 *
 * Admin panel theke customer-der list dekha, details check kora ebong status (active, banned, inactive) update korar API.
 */
class CustomerController extends Controller
{
    use ApiResponseTrait;

    /**
     * CustomerController constructor.
     * * @param UserService $userService
     */
    public function __construct(protected UserService $userService) {}

    /**
     * Display a listing of customers.
     * * System-e thaka shob customer-der list dekhabe (Pagination shoho).
     * * @queryParam page int Documentation-er jonno page number. Example: 1
     * @queryParam per_page int Ek page-e koyta record thakbe. Example: 10
     * @authenticated
     */
    public function index(): AnonymousResourceCollection
    {
        $customers = User::where('user_type', 'customer')
            ->latest()
            ->paginate(request('per_page', 15));

        return UserResource::collection($customers);
    }

    /**
     * Display the specified customer.
     * * Specific ekjon customer-er purno details dekhabe ID-r maddhome.
     * * @urlParam user int required User-er ID. Example: 5
     * @authenticated
     */
    public function show(User $user): JsonResponse
    {
        // Security check: Jodi user customer na hoye admin hoy
        if ($user->user_type !== 'customer') {
            return $this->errorResponse("Requested resource is not a customer", 404);
        }

        return $this->successResponse(new UserResource($user), "Customer details fetched");
    }

    /**
     * Update customer status.
     * * Admin panel theke customer-ke active, inactive ba banned mark kora jabe.
     * * @urlParam user int required User-er ID. Example: 5
     * @bodyParam status string required Customer-er notun status (active, inactive, banned). Example: banned
     * @authenticated
     */
    public function update(UpdateStatusRequest $request, User $user): JsonResponse
    {
        try {
            // Service layer call kore status update kora hochhe
            $updatedUser = $this->userService->updateStatus($user, $request->status);

            return $this->successResponse(
                new UserResource($updatedUser),
                "Customer status updated to '{$request->status}' successfully"
            );
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }

    /**
     * Remove the customer.
     * * Customer-ke system theke permanently delete kora.
     * * @urlParam user int required User-er ID. Example: 5
     * @authenticated
     */
    public function destroy(User $user): JsonResponse
    {
        try {
            if ($user->user_type !== 'customer') {
                return $this->errorResponse("Only customers can be deleted from this endpoint", 403);
            }

            $user->delete();
            return $this->successResponse(null, "Customer deleted successfully");
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }
}

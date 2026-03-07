<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\v1\Auth\LoginRequest;
use App\Http\Requests\Api\v1\Auth\RegisterRequest;
use App\Http\Resources\Api\v1\UserResource;
use App\Services\AuthService;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @group Authentication Management
 *
 * User registration, login, profile ebong logout handle korar API.
 */
class AuthController extends Controller
{
    use ApiResponseTrait;

    /**
     * AuthController constructor.
     * * @param AuthService $authService
     */
    public function __construct(protected AuthService $authService) {}

    /**
     * User Registration
     * * Notun account toiri korun. Mobile number mandatory ebong email optional.
     * * @unauthenticated
     * @param RegisterRequest $request
     * @return JsonResponse
     */
    public function register(RegisterRequest $request): JsonResponse
    {
        try {
            $user = $this->authService->register($request->validated());

            return $this->successResponse(
                new UserResource($user),
                "Registration successful. Please verify your phone number.",
                201
            );
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 500);
        }
    }

    /**
     * User Login
     * * Login ID (Email ba Phone) ebong Password diye system-e login korun.
     * * @unauthenticated
     * @param LoginRequest $request
     * @return JsonResponse
     */
    public function login(LoginRequest $request): JsonResponse
    {
        try {
            $result = $this->authService->login($request->validated());

            $data = [
                'user'  => new UserResource($result['user']),
                'token' => $result['token']
            ];

            return $this->successResponse($data, "Login successful");
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 422);
        }
    }

    /**
     * Get User Profile
     * * Authenticated user-er purno details dekhabe.
     * * @authenticated
     * @return JsonResponse
     */
    public function profile(): JsonResponse
    {
        return $this->successResponse(
            new UserResource(auth()->user()),
            "Profile data fetched"
        );
    }

    /**
     * User Logout
     * * Current session-er token delete kore logout korun.
     * * @authenticated
     * @return JsonResponse
     */
    public function logout(): JsonResponse
    {
        auth()->user()->currentAccessToken()->delete();
        return $this->successResponse(null, "Logged out successfully");
    }
}

<?php

namespace App\Modules\Auth\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Modules\Auth\DTOs\LoginRequestData;
use App\Modules\UserManagement\Resources\V1\UserResource;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Exception;

class AuthController extends Controller
{
    use ApiResponse;

    /**
     * Handle stateless API login via SPA Auth or Token.
     */
    public function login(Request $request): JsonResponse
    {
        try {
            // Validate incoming raw request into strict DTO
            $data = LoginRequestData::from($request->all());

            if (Auth::attempt(['email' => $data->email, 'password' => $data->password], $data->remember)) {
                $user = Auth::user();
                
                // Track School Context statelessly if present
                $schoolId = $user->school_id;

                return $this->successResponse(
                    data: UserResource::make($user),
                    message: 'Login successful.'
                );
            }

            return $this->errorResponse(
                message: 'Invalid credentials provided.',
                code: 401,
                errorCode: 'INVALID_CREDENTIALS'
            );

        } catch (Exception $e) {
            return $this->errorResponse(
                message: $e->getMessage(),
                code: 500,
                errorCode: 'AUTH_ERROR'
            );
        }
    }

    /**
     * Handle stateless token generation for Mobile Apps.
     * Note: Next.js SPA should use the standard login() above with CSRF cookies.
     */
    public function mobileLogin(Request $request): JsonResponse
    {
        try {
            $data = LoginRequestData::from($request->all());

            if (Auth::attempt(['email' => $data->email, 'password' => $data->password])) {
                $user = Auth::user();
                $token = $user->createToken($data->device_name)->plainTextToken;

                return $this->successResponse(
                    data: [
                        'user' => UserResource::make($user),
                        'token' => $token
                    ],
                    message: 'Mobile login successful.'
                );
            }

            return $this->errorResponse('Invalid credentials.', [], 401, 'INVALID_CREDENTIALS');

        } catch (Exception $e) {
            return $this->errorResponse($e->getMessage(), [], 500, 'AUTH_ERROR');
        }
    }

    /**
     * Handle stateless logout.
     */
    public function logout(Request $request): JsonResponse
    {
        // For Next.js SPA
        Auth::guard('web')->logout();
        
        // For Mobile API tokens
        if ($request->user()) {
            $request->user()->currentAccessToken()?->delete();
        }

        return $this->successResponse(null, 'Successfully logged out.');
    }

    /**
     * Return current authenticated user.
     */
    public function user(Request $request): JsonResponse
    {
        return $this->successResponse(
            data: UserResource::make($request->user()->load(['roles', 'permissions'])),
            message: 'User retrieved successfully.'
        );
    }
}

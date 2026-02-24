<?php

namespace App\Traits;

use Illuminate\Http\JsonResponse;

trait ApiResponse
{
    /**
     * Return a standardized success JSON response.
     *
     * @param mixed $data The primary payload (Resource/Collection)
     * @param string $message A human-readable success message
     * @param int $code HTTP Status code
     * @return JsonResponse
     */
    protected function successResponse($data = null, string $message = 'Success', int $code = 200): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'message' => $message,
            'data' => $data,
            'meta' => [
                'timestamp' => now()->toIso8601String(),
            ],
        ], $code);
    }

    /**
     * Return a standardized error JSON response.
     *
     * @param string $message A human-readable error description
     * @param array $errors Field-specific validation errors
     * @param int $code HTTP Error code (400, 401, 403, 404, 422, 500)
     * @param string $errorCode A machine-readable error constant (e.g. VALIDATION_FAILED)
     * @return JsonResponse
     */
    protected function errorResponse(string $message, array $errors = [], int $code = 400, string $errorCode = 'ERROR'): JsonResponse
    {
        return response()->json([
            'status' => 'error',
            'message' => $message,
            'code' => $errorCode,
            'errors' => empty($errors) ? null : $errors,
        ], $code);
    }
}

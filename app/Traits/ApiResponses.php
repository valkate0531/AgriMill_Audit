<?php

namespace App\Traits;

use Illuminate\Http\JsonResponse;

trait ApiResponses
{
    /**
     * Return a 200 OK response with optional data.
     */
    protected function ok(string $message, mixed $data = []): JsonResponse
    {
        return $this->success($message, $data, 200);
    }

    /**
     * Return a standardized JSON success response.
     */
    protected function success(string $message, mixed $data = [], int $statusCode = 200): JsonResponse
    {
        return response()->json([
            'data' => $data,
            'message' => $message,
            'status' => $statusCode,
        ], $statusCode);
    }

    /**
     * Return a standardized JSON error response.
     */
    protected function error(string|array $errors, int $statusCode = 400): JsonResponse
    {
        if (is_string($errors)) {
            return response()->json([
                'message' => $errors,
                'status' => $statusCode,
            ], $statusCode);
        }

        return response()->json([
            'errors' => $errors,
        ], $statusCode);
    }
}

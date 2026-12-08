<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Shared JSON response and validation helpers for internal API controllers.
 */
abstract class BaseApiController extends Controller
{
    /**
     * Return a standardized success JSON payload.
     */
    protected function okResponse(mixed $data, string $message, int $status = 200, array $extra = []): JsonResponse
    {
        return response()->json(array_merge([
            'status' => 'success',
            'message' => $message,
        ], $extra, [
            'data' => $data,
        ]), $status);
    }

    /**
     * Return a standardized 404 Not Found JSON payload.
     */
    protected function notFoundResponse(string $message): JsonResponse
    {
        return response()->json([
            'status' => 'error',
            'message' => $message,
        ], 404);
    }

    /**
     * Validate full payloads for PUT/POST and partial payloads for PATCH.
     */
    protected function validatePayload(Request $request, array $rules, array $messages = [], array $attributes = []): array
    {
        if ($request->isMethod('patch')) {
            $rules = array_map(
                fn (array $fieldRules): array => ['sometimes', ...$fieldRules],
                $rules
            );
        }

        return $request->validate($rules, $messages, $attributes);
    }
}

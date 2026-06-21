<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Support\ApiResponder;
use Illuminate\Http\JsonResponse;

abstract class BaseController extends Controller
{
    /**
     * JSON success envelope. Pass `$status` (e.g. 201) when the HTTP code differs from 200.
     *
     * @param  array<string, mixed>  $meta
     */
    protected function success(
        mixed $data = null,
        ?string $message = null,
        int $status = 200,
        array $meta = []
    ): JsonResponse {
        return ApiResponder::success($data, $message, $status, $meta);
    }

    /**
     * JSON error envelope `{ success, message, error: { code, details } }`.
     */
    protected function error(string $message, int $status = 400, mixed $details = null): JsonResponse
    {
        return ApiResponder::error($message, $status, $details);
    }

    protected function noContent(): JsonResponse
    {
        return response()->json(null, 204);
    }
}

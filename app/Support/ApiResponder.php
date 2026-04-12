<?php

namespace App\Support;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;

final class ApiResponder
{
    /**
     * @param  array<string, mixed>  $meta  Merged with pagination meta when $data is a {@see LengthAwarePaginator}.
     */
    public static function success(
        mixed $data = null,
        ?string $message = null,
        int $status = 200,
        array $meta = []
    ): JsonResponse {
        if ($data instanceof LengthAwarePaginator) {
            $payloadData = $data->items();
            $meta = array_replace_recursive([
                'pagination' => [
                    'current_page' => $data->currentPage(),
                    'last_page' => $data->lastPage(),
                    'per_page' => $data->perPage(),
                    'total' => $data->total(),
                    'from' => $data->firstItem(),
                    'to' => $data->lastItem(),
                ],
            ], $meta);
        } else {
            $payloadData = $data;
        }

        if ($payloadData === null) {
            $payloadData = new \stdClass;
        }

        $metaPayload = $meta === [] ? new \stdClass : $meta;

        return response()->json([
            'success' => true,
            'message' => $message ?? __('api.success'),
            'data' => $payloadData,
            'meta' => $metaPayload,
        ], $status, [], JSON_UNESCAPED_UNICODE);
    }

    /**
     * @param  mixed  $details  Validation errors, extra fields, or null.
     */
    public static function error(string $message, int $httpStatus = 400, mixed $details = null): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => $message,
            'error' => [
                'code' => $httpStatus,
                'details' => $details,
            ],
        ], $httpStatus, [], JSON_UNESCAPED_UNICODE);
    }

    public static function fromValidationException(ValidationException $exception): JsonResponse
    {
        return self::error(
            __('api.validation_invalid'),
            $exception->status,
            $exception->errors()
        );
    }
}

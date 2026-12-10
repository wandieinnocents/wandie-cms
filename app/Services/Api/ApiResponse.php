<?php

namespace App\Services\Api;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Resources\Json\ResourceCollection;

/**
 * The single JSON envelope for API v1:
 *
 *   { "success": bool, "status_code": int, "message": string, "data": ..., "meta": {...}? }
 *
 * Same shape as the legacy App\Helpers\ApiResponseHelper so old and new
 * clients read responses the same way.
 */
class ApiResponse
{
    public static function success(mixed $data = null, string $message = 'OK', int $status = 200, array $meta = []): JsonResponse
    {
        if ($data instanceof ResourceCollection && $data->resource instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator) {
            $paginator = $data->resource;
            $meta += [
                'pagination' => [
                    'current_page' => $paginator->currentPage(),
                    'per_page' => $paginator->perPage(),
                    'total' => $paginator->total(),
                    'last_page' => $paginator->lastPage(),
                ],
            ];
        }

        if ($data instanceof JsonResource) {
            $data = $data->resolve(request());
        }

        return static::make(true, $status, $message, $data, $meta);
    }

    public static function error(string $message, int $status = 400, mixed $errors = null): JsonResponse
    {
        $payload = $errors === null ? [] : ['errors' => $errors];

        return static::make(false, $status, $message, null, [], $payload);
    }

    protected static function make(bool $success, int $status, string $message, mixed $data, array $meta, array $extra = []): JsonResponse
    {
        $body = [
            'success' => $success,
            'status_code' => $status,
            'message' => $message,
        ];

        if ($data !== null) {
            $body['data'] = $data;
        }

        if ($meta !== []) {
            $body['meta'] = $meta;
        }

        return response()->json($body + $extra, $status);
    }
}

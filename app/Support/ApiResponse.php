<?php

namespace App\Support;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Resources\Json\ResourceCollection;

class ApiResponse
{
    public static function success(mixed $data = null, ?string $message = null, int $status = 200, array $meta = []): JsonResponse
    {
        $payload = [
            'success' => true,
            'message' => $message,
        ];

        if ($data instanceof LengthAwarePaginator) {
            $payload['data'] = $data->items();
            $payload['meta'] = array_merge([
                'current_page' => $data->currentPage(),
                'per_page' => $data->perPage(),
                'total' => $data->total(),
                'last_page' => $data->lastPage(),
            ], $meta);
        } elseif ($data instanceof JsonResource || $data instanceof ResourceCollection) {
            $resolved = $data->response()->getData(true);
            $payload['data'] = $resolved['data'] ?? $resolved;
            if (isset($resolved['meta'])) {
                $payload['meta'] = array_merge($resolved['meta'], $meta);
            } elseif (! empty($meta)) {
                $payload['meta'] = $meta;
            }
        } else {
            $payload['data'] = $data;
            if (! empty($meta)) {
                $payload['meta'] = $meta;
            }
        }

        return response()->json($payload, $status);
    }

    public static function error(string $message, int $status = 400, mixed $errors = null, ?string $code = null): JsonResponse
    {
        $payload = [
            'success' => false,
            'message' => $message,
        ];

        if ($code) {
            $payload['code'] = $code;
        }

        if ($errors !== null) {
            $payload['errors'] = $errors;
        }

        return response()->json($payload, $status);
    }
}

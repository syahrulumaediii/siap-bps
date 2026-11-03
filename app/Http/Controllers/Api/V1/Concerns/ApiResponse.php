<?php

namespace App\Http\Controllers\Api\V1\Concerns;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\JsonResponse;

trait ApiResponse
{
    /**
     * Format respons JSON sukses standar.
     *
     * @param  array<string, mixed>  $extra
     */
    protected function successResponse(
        mixed $data = null,
        string $message = 'Data berhasil dimuat.',
        int $status = 200,
        array $extra = []
    ): JsonResponse {
        $payload = [
            'message' => $message,
            'data' => $data,
        ];

        foreach ($extra as $key => $val) {
            $payload[$key] = $val;
        }

        return response()->json($payload, $status);
    }

    /**
     * Format respons JSON daftar dengan pagination standar.
     *
     * @param  class-string  $resourceClass
     * @param  array<string, mixed>  $extraMeta
     */
    protected function paginatedResponse(
        LengthAwarePaginator $paginator,
        string $resourceClass,
        string $message = 'Data berhasil dimuat.',
        array $extraMeta = []
    ): JsonResponse {
        return response()->json([
            'message' => $message,
            'data' => $resourceClass::collection($paginator->getCollection())->resolve(),
            'meta' => array_merge([
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
            ], $extraMeta),
        ]);
    }

    /**
     * Format respons JSON error standar.
     *
     * @param  array<string, mixed>  $errors
     */
    protected function errorResponse(
        string $message,
        array $errors = [],
        int $status = 422
    ): JsonResponse {
        $payload = ['message' => $message];

        if ($errors !== []) {
            $payload['errors'] = $errors;
        }

        return response()->json($payload, $status);
    }
}

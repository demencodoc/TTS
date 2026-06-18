<?php

namespace App\Http\Responses;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Resources\Json\ResourceCollection;

class ApiResponse
{
    public static function success(
        mixed $data = null,
        ?string $message = null,
        int $status = 200
    ): JsonResponse {
        $payload = ['success' => true];
        
        if ($message !== null) {
            $payload['message'] = $message;
        }

        if ($data !== null) {
            $payload['data'] = $data;
        }

        return response()->json($payload, $status);
    }

    public static function resource(
        JsonResource $resource,
        ?string $message = null,
        int $status = 200
    ): JsonResponse {
        return self::success($resource->resolve(), $message, $status);
    }

    public static function collection(
        ResourceCollection $collection,
        ?string $message = null,
        int $status = 200
    ): JsonResponse {
        $resolved = $collection->response()->getData(true);

        return response()->json([
            'success' => true,
            'message' => $message,
            ...$resolved,
        ], $status);
    }

    public static function error(
        string $message,
        int $status = 400,
        ?array $errors = null
    ): JsonResponse {
        $payload = [
            'success' => false,
            'message' => $message,
        ];

        if ($errors !== null) {
            $payload['errors'] = $errors;
        }

        return response()->json($payload, $status);
    }
}

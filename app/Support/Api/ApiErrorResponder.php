<?php

namespace App\Support\Api;

use Illuminate\Http\JsonResponse;

class ApiErrorResponder
{
    public static function make(
        string $message,
        int $status,
        string $code,
        array $errors = [],
        array $meta = []
    ): JsonResponse {
        $payload = [
            'success' => false,
            'message' => $message,
            'error' => [
                'code' => $code,
                'status' => $status,
            ],
        ];

        if ($errors !== []) {
            $payload['error']['details'] = $errors;
        }

        if ($meta !== []) {
            $payload['error']['meta'] = $meta;
        }

        return response()->json($payload, $status);
    }
}

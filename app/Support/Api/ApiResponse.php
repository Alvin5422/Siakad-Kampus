<?php

namespace App\Support\Api;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;

trait ApiResponse
{
    protected function success(array $data = [], string $message = 'OK', int $status = 200): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data,
        ], $status);
    }

    protected function paginated(LengthAwarePaginator|Paginator $paginator, callable $transformer, ?Request $request = null, string $message = 'OK'): JsonResponse
    {
        $items = collect($paginator->items())->map($transformer)->values();

        $payload = [
            'items' => $items,
            'meta' => [
                'pagination' => [
                    'current_page' => method_exists($paginator, 'currentPage') ? $paginator->currentPage() : 1,
                    'per_page' => method_exists($paginator, 'perPage') ? $paginator->perPage() : count($items),
                    'total' => method_exists($paginator, 'total') ? $paginator->total() : count($items),
                    'last_page' => method_exists($paginator, 'lastPage') ? $paginator->lastPage() : 1,
                    'from' => method_exists($paginator, 'firstItem') ? $paginator->firstItem() : null,
                    'to' => method_exists($paginator, 'lastItem') ? $paginator->lastItem() : null,
                ],
            ],
        ];

        if ($request) {
            $payload['meta']['filters'] = collect($request->query())
                ->map(fn ($value) => is_string($value) ? trim($value) : $value)
                ->filter(fn ($value) => $value !== null && $value !== '')
                ->all();
        }

        return $this->success($payload, $message);
    }

    protected function perPage(Request $request, int $default = 15, int $max = 100): int
    {
        $perPage = $request->integer('per_page') ?: $default;

        return max(1, min($perPage, $max));
    }
}

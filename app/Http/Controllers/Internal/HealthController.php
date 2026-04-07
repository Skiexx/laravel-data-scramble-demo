<?php

declare(strict_types=1);

namespace App\Http\Controllers\Internal;

use Illuminate\Http\JsonResponse;

class HealthController
{
    /** Проверка здоровья сервиса. */
    public function check(): JsonResponse
    {
        return response()->json([
            'status' => 'ok',
            'service' => config('app.name'),
            'timestamp' => now()->toISOString(),
        ]);
    }

    /** Метрики сервиса. */
    public function metrics(): JsonResponse
    {
        return response()->json([
            'uptime' => 12345,
            'memory_usage' => memory_get_usage(true),
            'php_version' => PHP_VERSION,
        ]);
    }
}

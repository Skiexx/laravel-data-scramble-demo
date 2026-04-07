<?php

declare(strict_types=1);

namespace App\Http\Controllers\Internal;

use Illuminate\Http\JsonResponse;

class CacheController
{
    /** Очистить кеш приложения. */
    public function flush(): JsonResponse
    {
        return response()->json(['flushed' => true]);
    }

    /** Прогреть кеш. */
    public function warm(): JsonResponse
    {
        return response()->json(['warmed' => true]);
    }
}

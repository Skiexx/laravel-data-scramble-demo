<?php

declare(strict_types=1);

use App\Http\Controllers\Internal\CacheController;
use App\Http\Controllers\Internal\HealthController;
use Illuminate\Support\Facades\Route;

Route::get('health', [HealthController::class, 'check']);
Route::get('metrics', [HealthController::class, 'metrics']);
Route::post('cache/flush', [CacheController::class, 'flush']);
Route::post('cache/warm', [CacheController::class, 'warm']);

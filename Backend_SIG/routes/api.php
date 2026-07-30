<?php

use App\Http\Controllers\Api\LocationController;
use App\Http\Controllers\Api\RoutingController;
use App\Http\Middleware\RequireSigApiKey;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::get('/health', function () {
    DB::connection()->getPdo();

    return response()->json([
        'status' => 'ok',
        'service' => 'SIG API',
        'database' => 'connected',
        'time' => now()->toIso8601String(),
    ]);
});

Route::middleware(RequireSigApiKey::class)->group(function (): void {
    Route::apiResource('locations', LocationController::class);
    Route::post('/routing/route', [RoutingController::class, 'route']);
});

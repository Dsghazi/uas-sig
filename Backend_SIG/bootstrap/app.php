<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        apiPrefix: 'api',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Diletakkan paling awal agar request OPTIONS/CORS untuk endpoint API
        // selalu dijawab sebelum route atau middleware lain diproses.
        $middleware->prepend(\App\Http\Middleware\ApiCors::class);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();

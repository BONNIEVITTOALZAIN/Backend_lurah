<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'Role'          => App\Http\Middleware\CekRole::class,
            'login.throttle' => App\Http\Middleware\LoginThrottle::class,
            'security.headers' => App\Http\Middleware\SecurityHeaders::class,
        ]);

        // Terapkan security headers ke semua response API
        $middleware->api(prepend: [
            App\Http\Middleware\SecurityHeaders::class,
        ]);

        // Global throttle: maks 120 request/menit per IP untuk seluruh API (anti-DDoS)
        $middleware->throttleApi();
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();

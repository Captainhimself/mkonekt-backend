<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // API token auth uses Sanctum's auth:sanctum middleware in routes/api.php.
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Laravel will return JSON validation/auth errors when Accept: application/json is sent.
    })->create();

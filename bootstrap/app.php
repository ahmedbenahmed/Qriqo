<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'owner' => \App\Http\Middleware\OwnerAuth::class,
            'admin' => \App\Http\Middleware\AdminAuth::class,
        ]);
        // The public order endpoint is called from the QR menu page; prices are recomputed server-side and
        // the table token authorises the request.
        $middleware->validateCsrfTokens(except: ['m/*/order']);
        // Behind a reverse proxy / hosting load balancer: trust X-Forwarded-* headers for https and client IP.
        $middleware->trustProxies(at: '*');
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();

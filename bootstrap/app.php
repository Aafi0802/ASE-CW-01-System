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
        $middleware->alias([
            'role' => \App\Http\Middleware\RoleMiddleware::class,
            'rdc.access' => \App\Http\Middleware\EnsureRdcAccess::class,
        ]);
        
        $middleware->api(append: [
            \Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (\App\Exceptions\InsufficientStockException $e, $request) {
            return response()->json([
                'message'    => $e->getMessage(),
                'product_id' => $e->productId,
                'available'  => $e->available,
            ], 422);
        });

        $exceptions->render(function (\App\Exceptions\InvalidOrderStatusException $e, $request) {
            return response()->json(['message' => $e->getMessage()], 409);
        });

        $exceptions->render(function (\App\Exceptions\UnauthorisedRdcAccessException $e, $request) {
            return response()->json(['message' => $e->getMessage()], 403);
        });
    })->create();

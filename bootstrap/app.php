<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'role' => \App\Http\Middleware\RoleMiddleware::class,
            'active.periode' => \App\Http\Middleware\CheckActivePeriodeMiddleware::class,
        ]);

        // Add SPA middleware to web group
        $middleware->web(append: [
            \App\Http\Middleware\SPAMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (\Illuminate\Auth\Access\AuthorizationException $e, $request) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Anda tidak memiliki akses ke halaman ini'], 403);
            }
            return response()->view('errors.403', ['exception' => $e], 403);
        });

        $exceptions->render(function (\Illuminate\Database\Eloquent\ModelNotFoundException $e, $request) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Data tidak ditemukan'], 404);
            }
            return response()->view('errors.404', ['exception' => $e], 404);
        });

        $exceptions->render(function (\Illuminate\Database\QueryException $e, $request) {
            \Log::error('Database Query Exception', [
                'message' => $e->getMessage(),
                'sql' => $e->getSql() ?? 'N/A',
                'bindings' => $e->getBindings() ?? [],
                'user_id' => auth()->id(),
                'url' => $request->fullUrl(),
            ]);

            if ($request->expectsJson()) {
                return response()->json(['message' => 'Terjadi kesalahan pada database. Silakan coba lagi.'], 500);
            }
            return response()->view('errors.500', [
                'exception' => $e,
                'message' => 'Terjadi kesalahan pada database. Silakan coba lagi.'
            ], 500);
        });

        $exceptions->render(function (\Throwable $e, $request) {
            \Log::error('Application Exception', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
                'user_id' => auth()->id(),
                'url' => $request->fullUrl(),
            ]);

            if ($request->expectsJson()) {
                return response()->json(['message' => 'Terjadi kesalahan. Silakan coba lagi.'], 500);
            }

            // Return default error page for other exceptions
            return null;
        });
    })->create();

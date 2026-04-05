<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Log;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
// use Throwable;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'role' => App\Http\Middleware\RoleMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->stopIgnoring(AuthenticationException::class);

        // Handler untuk AuthenticationException
        $exceptions->render(function (AuthenticationException $exception, Request $request) {
            if ($request->is('api/*')) {
                return response()->json(
                    api_format(false, ['message' => 'Unauthenticated.'], [], []),
                    401
                );
            }

            return null;
        });

        // Handler untuk 404 Not Found
        $exceptions->render(function (NotFoundHttpException $exception, Request $request) {
            if ($request->is('api/*')) {
                return response()->json(
                    api_format(false, ['message' => 'Resource not found.'], [], []),
                    404
                );
            }
            return null;
        });

        // Handler untuk 405 Method Not Allowed
        $exceptions->render(function (MethodNotAllowedHttpException $exception, Request $request) {
            if ($request->is('api/*')) {
                return response()->json(
                    api_format(false, ['message' => 'Method not allowed.'], [], []),
                    405
                );
            }
            return null;
        });

        // Handler untuk exception lainnya (default)
        $exceptions->render(function (Throwable $exception, Request $request) {
            if ($request->is('api/*')) {
                $statusCode = $exception->getCode();
                if (method_exists($exception, 'getStatusCode')) {
                    $statusCode = $exception->getStatusCode();
                }

                if (!is_numeric($statusCode) || $statusCode < 100 || $statusCode > 599) {
                    $statusCode = 500;
                }

                // Untuk production, jangan tampilkan detail error
                $message = app()->environment('production')
                    ? 'Terjadi kesalahan pada server.'
                    : $exception->getMessage();
                if (!app()->environment('production')) {
                    Log::error('API Exception', [
                        'message' => $exception->getMessage(),
                        'file' => $exception->getFile(),
                        'line' => $exception->getLine(),
                        'trace' => $exception->getTraceAsString(),
                    ]);
                }

                return response()->json(
                    api_format(false, ['message' => $message], [], []),
                    (int) $statusCode
                );
            }

            return null;
        });
    })->create();

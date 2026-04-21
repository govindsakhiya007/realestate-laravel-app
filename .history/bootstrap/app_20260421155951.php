<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Validation\ValidationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Illuminate\Database\QueryException;

use App\Repositories\Interfaces\RealEstateRepositoryInterface;
use App\Repositories\RealEstateRepository;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        api: __DIR__.'/../routes/api.php',
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Validation Errors
        $exceptions->render(function (
            ValidationException $e,
            $request
        ) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $e->errors()
                ], 422);
            }
        });

        // Model Not Found
        $exceptions->render(function (
            ModelNotFoundException $e,
            $request
        ) {

            return response()->json([
                'success' => false,
                'message' => $e->getMessage() ?: 'Resource not found'
            ], 404);

        });

        // HTTP Exception
        $exceptions->render(function (
            HttpException $e,
            $request
        ) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage() ?: 'HTTP error'
            ], $e->getStatusCode());
        });

        // Database Errors
        $exceptions->render(function (
            QueryException $e,
            $request
        ) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage() ?: 'Database error'
            ], 500);
        });

        // Default Error
        $exceptions->render(function (
            Throwable $e,
            $request
        ) {
            return response()->json([
                'success' => false,
                'message' => config('app.debug')
                    ? $e->getMessage()
                    : 'Something went wrong'
            ], 500);
        });
    })->withBindings([
        RealEstateRepositoryInterface::class => RealEstateRepository::class
    ])
    ->create();

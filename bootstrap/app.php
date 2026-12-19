<?php

use Illuminate\Database\QueryException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'role' => \App\Http\Middleware\RoleMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->render(function (Throwable $e, Request $request) {
            if ($request->expectsJson() && $e instanceof ValidationException) {
                return response()->json([
                    'message' => implode(' ', collect($e->errors())->flatten()->all()),
                    'errors'  => $e->errors(),
                ], 422);
            }

            if (! $request->expectsJson()) {
                if ($e instanceof ValidationException) {
                    return back()
                        ->withErrors($e->errors())
                        ->withInput()
                        ->with('popup_error', collect($e->errors())->flatten()->implode(' | '));
                }

                if ($e instanceof QueryException) {
                    report($e);
                    return back()
                        ->withInput()
                        ->with('popup_error', 'Terjadi kendala saat menyimpan data ke database.');
                }
            }

            return null;
        });
    })->create();
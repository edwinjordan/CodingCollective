<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Symfony\Component\HttpKernel\Exception\UnauthorizedHttpException;
use Tymon\JWTAuth\Exceptions\TokenExpiredException;
use Tymon\JWTAuth\Exceptions\TokenInvalidException;
use Tymon\JWTAuth\Exceptions\JWTException;
use Illuminate\Auth\AuthenticationException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Handle Authentication Exception (token not provided)
        $exceptions->render(function (AuthenticationException $e, $request) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Token tidak ditemukan. Silakan login terlebih dahulu.',
                    'error' => 'token_not_found'
                ], 401);
            }
            return null; // Let Laravel handle web requests normally
        });

        // Handle JWT Token Expired
        $exceptions->render(function (TokenExpiredException $e, $request) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Token telah kadaluarsa. Silakan login kembali.',
                    'error' => 'token_expired'
                ], 401);
            }
            return null;
        });

        // Handle JWT Token Invalid
        $exceptions->render(function (TokenInvalidException $e, $request) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Token tidak valid. Silakan login kembali.',
                    'error' => 'token_invalid'
                ], 401);
            }
            return null;
        });

        // Handle JWT Token Not Found
        $exceptions->render(function (JWTException $e, $request) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Token tidak ditemukan. Silakan login terlebih dahulu.',
                    'error' => 'token_not_found'
                ], 401);
            }
            return null;
        });

        // Handle Unauthorized HTTP Exception
        $exceptions->render(function (UnauthorizedHttpException $e, $request) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda tidak memiliki akses. Silakan login terlebih dahulu.',
                    'error' => 'unauthorized'
                ], 401);
            }
            return null;
        });
    })->create();

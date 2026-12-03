<?php

use App\Exceptions\ApiException;
use App\Http\Middleware\CheckRole;
use App\Http\Middleware\JwtMiddleware;
use Illuminate\Foundation\Application;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Request;
use Tymon\JWTAuth\Exceptions\JWTException;
use \Illuminate\Http\Response as StatusCode;
use Illuminate\Auth\AuthenticationException;
use League\Config\Exception\ValidationException;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Tymon\JWTAuth\Exceptions\TokenExpiredException;
use Tymon\JWTAuth\Exceptions\TokenInvalidException;
use Tymon\JWTAuth\Exceptions\TokenBlacklistedException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\UnauthorizedHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'jwt' => JwtMiddleware::class,
            'role' => CheckRole::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {

        $exceptions->render(function (ApiException $e) {
            return response()->json([
                'error' => $e->getMessage(),
            ], $e->getCode());
        });

        $exceptions->render(function (NotFoundHttpException $e) {
            $previous = $e->getPrevious();

            if ($previous instanceof ModelNotFoundException) {
                return response()->json([
                    'error' => $e->getMessage(),
                ], StatusCode::HTTP_NOT_FOUND);
            }

            return response()->json([
                'error' => $e->getMessage(),
            ], StatusCode::HTTP_NOT_FOUND);
        });

        $exceptions->render(function (JWTException $e) {
            return response()->json([
                'error' => $e->getMessage(),
            ], $e->getCode());
        });

        $exceptions->render(function (QueryException $e) {
            return response()->json([
                'error' => $e->getMessage(),
            ], StatusCode::HTTP_INTERNAL_SERVER_ERROR);
        });

        $exceptions->render(function (RuntimeException $e) {
            return response()->json([
                'error' => $e->getMessage(),
            ], StatusCode::HTTP_INTERNAL_SERVER_ERROR);
        });
    })->create();

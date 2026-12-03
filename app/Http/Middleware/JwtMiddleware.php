<?php

namespace App\Http\Middleware;

use Closure;
use Exception;
use Illuminate\Http\Request;
use App\Exceptions\ApiException;
use Tymon\JWTAuth\Facades\JWTAuth;
use \Illuminate\Http\Response as StatusCode;

class JwtMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        try {
            JWTAuth::parseToken()->authenticate();
        } catch (Exception $e) {
            throw new ApiException(trans('auth.unauthorized'), StatusCode::HTTP_UNAUTHORIZED);
        }

        return $next($request);
    }
}

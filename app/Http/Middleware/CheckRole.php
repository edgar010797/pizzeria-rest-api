<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\Users;
use Illuminate\Http\Request;
use App\Exceptions\ApiException;
use Illuminate\Support\Facades\Auth;
use \Illuminate\Http\Response as StatusCode;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->get('email') ? Users::where('email', $request->get('email'))->first() : Auth::user();

        if ($user && $user->exists() && !$user->isAdmin()) {
            throw new ApiException(trans('auth.forbidden'), StatusCode::HTTP_FORBIDDEN);
        }

        return $next($request);
    }
}

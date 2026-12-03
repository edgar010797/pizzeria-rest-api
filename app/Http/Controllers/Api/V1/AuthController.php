<?php

namespace App\Http\Controllers\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use \Illuminate\Http\Response as StatusCode;
use App\Services\Interfaces\AuthServiceInterface;
use App\Http\Requests\Api\V1\Auth\LoginUserRequest;
use App\Http\Requests\Api\V1\Auth\StoreUserRequest;

class AuthController extends Controller
{
    public function __construct(
        private AuthServiceInterface $authService
    ) {}

    public function register(StoreUserRequest $request): JsonResponse
    {
        return response()->json(
            $this->authService->register($request),
            StatusCode::HTTP_CREATED
        );
    }

    public function login(LoginUserRequest $request): JsonResponse
    {
        return response()->json(
            $this->authService->login($request)
        );
    }

    public function logout(): JsonResponse
    {
        $this->authService->logout();

        return response()->json([
            'message' => trans('auth.logout.success')
        ]);
    }

    public function getUser(): JsonResponse
    {
        return response()->json(
            $this->authService->getUser()
        );
    }

    public function updateUser(Request $request): JsonResponse
    {
        return response()->json(
            $this->authService->updateUser($request)
        );
    }
}

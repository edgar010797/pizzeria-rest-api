<?php

namespace App\Services;

use App\Models\Users;
use Illuminate\Http\Request;
use App\Exceptions\ApiException;
use Tymon\JWTAuth\Facades\JWTAuth;
use Illuminate\Support\Facades\Auth;
use \Illuminate\Http\Response as StatusCode;
use App\Services\Interfaces\AuthServiceInterface;
use App\Services\Interfaces\CartServiceInterface;
use App\Http\Requests\Api\V1\Auth\LoginUserRequest;
use App\Http\Requests\Api\V1\Auth\StoreUserRequest;

class AuthService implements AuthServiceInterface
{
	public function __construct(
		private CartServiceInterface $cartService
	) {}

	public function register(StoreUserRequest $request): array
	{
		$user = Users::create($request->all());
		$token = JWTAuth::fromUser($user);

		return [
			'token' => $token,
			'user' => $user,
		];
	}

	public function login(LoginUserRequest $request): array
	{
		$credentials = $request->only('email', 'password');

		if (!$token = JWTAuth::attempt($credentials)) {
			throw new ApiException(trans('auth.login.invalid_credentials'), StatusCode::HTTP_UNAUTHORIZED);
		}

		$this->cartService->mergeCookieCartToDatabase($request);

		return [
			'token' => $token,
			'expires_in' => auth('api')->factory()->getTTL() * 60,
		];
	}

	public function logout(): void
	{
		JWTAuth::invalidate(JWTAuth::getToken());
	}

	public function getUser(): mixed
	{
		if (!$user = Auth::user()) {
			throw new ApiException(trans('auth.user.not_found'), StatusCode::HTTP_NOT_FOUND);
		}

		return $user;
	}

	public function updateUser(Request $request): mixed
	{
		$user = Auth::user();
		$user->update($request->only(['name', 'email']));

		return $user;
	}
}

<?php

namespace App\Services\Interfaces;

use Illuminate\Http\Request;
use App\Http\Requests\Api\V1\Auth\LoginUserRequest;
use App\Http\Requests\Api\V1\Auth\StoreUserRequest;

interface AuthServiceInterface
{
	public function register(StoreUserRequest $request): array;
	public function login(LoginUserRequest $request): array;
	public function logout(): void;
	public function getUser(): mixed;
	public function updateUser(Request $request): mixed;
}

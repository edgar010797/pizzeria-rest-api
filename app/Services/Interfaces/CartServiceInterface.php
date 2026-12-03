<?php

namespace App\Services\Interfaces;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Requests\Api\V1\Auth\LoginUserRequest;
use App\Http\Requests\Api\V1\User\CreateCartRequest;
use App\Http\Requests\Api\V1\User\UpdateCartRequest;

interface CartServiceInterface
{
	public function getAllCartItems(): JsonResource;
	public function addCartItem(CreateCartRequest $request): JsonResource;
	public function updateCartItem(UpdateCartRequest $request, string|int $id): JsonResource;
	public function deleteCartItem(string|int $id): void;
	public function mergeCookieCartToDatabase(LoginUserRequest $request): void;
}

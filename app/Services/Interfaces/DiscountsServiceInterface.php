<?php

namespace App\Services\Interfaces;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Requests\Api\V1\Admin\CreateDiscountRequest;
use App\Http\Requests\Api\V1\Admin\UpdateDiscountsRequest;

interface DiscountsServiceInterface
{
	public function getAllDiscounts(): JsonResource;
	public function createDiscount(CreateDiscountRequest $request): JsonResource;
	public function getDiscount(string|int $id): JsonResource;
	public function updateDiscount(UpdateDiscountsRequest $request, string|int $id): JsonResource;
	public function deleteDiscount(string|int $id): void;
}

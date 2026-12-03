<?php

namespace App\Services\Interfaces;

use Illuminate\Support\Collection;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Requests\Api\V1\Admin\CreateProductRequest;
use App\Http\Requests\Api\V1\Admin\UpdateProductsRequest;

interface ProductsServiceInterface
{
	public function getAllProducts(): JsonResource;
	public function getAllProductsForUsers(): Collection;
	public function createProduct(CreateProductRequest $request): JsonResource;
	public function getProduct(string|int $id): JsonResource;
	public function getProductForUsers(string|int $id): JsonResource;
	public function updateProduct(UpdateProductsRequest $request, string|int $id): JsonResource;
	public function deleteProduct(string|int $id): void;
}

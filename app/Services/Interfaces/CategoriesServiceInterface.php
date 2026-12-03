<?php

namespace App\Services\Interfaces;

use Illuminate\Support\Collection;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Requests\Api\V1\Admin\CreateCategoryRequest;
use App\Http\Requests\Api\V1\Admin\UpdateCategoriesRequest;

interface CategoriesServiceInterface
{
	public function getAllCategories(): JsonResource;
	public function getAllCategoriesForUsers(): Collection;
	public function createCategory(CreateCategoryRequest $request): JsonResource;
	public function getCategory(string|int $id): JsonResource;
	public function getCategoryForUsers(string|int $id): JsonResource;
	public function updateCategory(UpdateCategoriesRequest $request, string|int $id): JsonResource;
	public function deleteCategory(string|int $id): void;
}

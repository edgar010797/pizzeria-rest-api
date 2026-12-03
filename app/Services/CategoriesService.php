<?php

namespace App\Services;

use App\Models\Products;
use App\Models\Categories;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Collection;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Api\V1\Admin\CategoriesResource;
use App\Services\Interfaces\CategoriesServiceInterface;
use App\Http\Requests\Api\V1\Admin\CreateCategoryRequest;
use App\Http\Requests\Api\V1\Admin\UpdateCategoriesRequest;
use App\Http\Resources\Api\V1\User\CategoriesResource as UserCategoriesResource;

class CategoriesService implements CategoriesServiceInterface
{
	public function getAllCategories(): JsonResource
	{
		return CategoriesResource::collection(
			Categories::query()
				->with(['children', 'parent'])
				->get()
		);
	}

	public function getAllCategoriesForUsers(): Collection
	{
		return Categories::query()
			->with(['children', 'parent'])
			->where('published', 1)
			->get()
			->map(function ($category) {
				return Cache::remember("categories.{$category->id}", config('cache.cacheDuration'), fn() => new UserCategoriesResource($category));
			});
	}

	public function createCategory(CreateCategoryRequest $request): JsonResource
	{
		return CategoriesResource::make(
			Categories::create($request->all())
		);
	}

	public function getCategoryForUsers(string|int $id): JsonResource
	{
		return Cache::remember('categories.' . $id, config('cache.cacheDuration'), function () use ($id) {
			return CategoriesResource::make(
				Categories::query()
					->with(['parent', 'children'])
					->where('id', $id)
					->where('published', 1)
					->firstOrFail()
			);
		});
	}

	public function getCategory(string|int $id): JsonResource
	{
		return CategoriesResource::make(
			Categories::query()
				->with(['children', 'parent'])
				->where('id', $id)
				->firstOrFail()
		);
	}

	public function updateCategory(UpdateCategoriesRequest $request, string|int $id): JsonResource
	{
		$category = Categories::findOrFail($id);
		$category->update($request->all());
		return CategoriesResource::make($category->load(['children', 'parent']));
	}

	public function deleteCategory(string|int $id): void
	{
		DB::transaction(function () use ($id) {
			Categories::findOrFail($id)->delete();
			Products::query()
				->where('category_id', $id)
				->update(['category_id' => null]);
		});
	}
}

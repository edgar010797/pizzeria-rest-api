<?php

namespace App\Services;

use App\Models\Products;
use App\Models\ProductImages;
use App\Models\ProductDiscounts;
use App\Models\ProductAttributes;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Api\V1\Admin\ProductsResource;
use App\Http\Resources\Api\V1\User\ProductsResource as ProductsResourceForUser;
use App\Services\Interfaces\ProductsServiceInterface;
use App\Http\Requests\Api\V1\Admin\CreateProductRequest;
use App\Http\Requests\Api\V1\Admin\UpdateProductsRequest;
use Illuminate\Support\Collection;

class ProductsService implements ProductsServiceInterface
{
	public function getAllProducts(): JsonResource
	{
		return ProductsResource::collection(
			Products::query()
				->with([
					'category',
					'images',
					'discounts',
					'variations',
					'variations.attribute',
					'variations.attribute.group'
				])
				->get()
		);
	}

	public function getAllProductsForUsers(): Collection
	{
		return Products::query()
			->with([
				'category',
				'images',
				'active_discounts',
				'variations',
				'variations.attribute',
				'variations.attribute.group'
			])
			->where('published', 1)
			->get()
			->map(function ($product) {
				return Cache::remember("products.$product->id", config('cache.cacheDuration'), fn() => new ProductsResourceForUser($product));
			});
	}

	public function createProduct(CreateProductRequest $request): JsonResource
	{
		return DB::transaction(function () use ($request) {
			$product = Products::create([
				'category_id' => $request->category_id,
				'name' => $request->name,
				'pagetitle' => $request->pagetitle,
				'description' => $request->description,
				'price' => $request->price,
				'meta_title' => $request->meta_title,
				'meta_description' => $request->meta_description,
				'meta_keyword' => $request->meta_keyword,
				'published' => $request->published,
			]);

			if ($request->has('discounts') && is_array($request->discounts)) {
				foreach ($request->discounts as $discount) {
					ProductDiscounts::create([
						'product_id' => $product->id,
						'discount_id' => $discount,
					]);
				}
			}

			if ($request->has('variations') && is_array($request->variations)) {
				foreach ($request->variations as $variationId => $attributeIds) {
					foreach ($attributeIds as $attributeId) {
						ProductAttributes::create([
							'product_id' => $product->id,
							'variation_id' => $variationId,
							'attribute_id' => $attributeId,
						]);
					}
				}
			}

			if ($request->has('images') && is_array($request->images)) {
				$images = [];
				foreach ($request->images as $image) {
					$fileName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
					$path = $image->storeAs('products', $fileName, 'public');
					$url = Storage::url($path);
					$images[] = $url;
				}

				ProductImages::create([
					'product_id' => $product->id,
					'images' => $images,
				]);
			}

			return ProductsResource::make($product->load([
				'category',
				'images',
				'discounts',
				'variations',
				'variations.attribute',
				'variations.attribute.group'
			]));
		});
	}

	public function getProduct(string|int $id): JsonResource
	{
		return ProductsResource::make(
			Products::query()
				->with([
					'category',
					'images',
					'active_discounts',
					'variations',
					'variations.attribute',
					'variations.attribute.group'
				])
				->where('id', $id)
				->firstOrFail()
		);
	}

	public function getProductForUsers(string|int $id): JsonResource
	{
		return Cache::remember('products.' . $id, config('cache.cacheDuration'), function () use ($id) {
			return ProductsResourceForUser::make(
				Products::query()
					->with([
						'category',
						'images',
						'active_discounts',
						'variations',
						'variations.attribute',
						'variations.attribute.group'
					])
					->where('id', $id)
					->where('published', 1)
					->firstOrFail()
			);
		});
	}

	public function updateProduct(UpdateProductsRequest $request, string|int $id): JsonResource
	{
		return DB::transaction(function () use ($request, $id) {
			$product = Products::findOrFail($id);
			$product->update([
				'category_id' => $request->category_id ?? $product->category_id,
				'name' => $request->name ?? $product->name,
				'pagetitle' => $request->pagetitle ?? $product->pagetitle,
				'description' => $request->description ?? $product->description,
				'price' => $request->price ?? $product->price,
				'meta_title' => $request->meta_title ?? $product->meta_title,
				'meta_description' => $request->meta_description ?? $product->meta_description,
				'meta_keyword' => $request->meta_keyword ?? $product->meta_keyword,
				'published' => $request->published ?? $product->published,
			]);

			if ($request->has('discounts') && is_array($request->discounts)) {
				ProductDiscounts::where('product_id', $product->id)->forceDelete();
				foreach ($request->discounts as $discount) {
					ProductDiscounts::create([
						'product_id' => $product->id,
						'discount_id' => $discount,
					]);
				}
			}

			if ($request->has('variations') && is_array($request->variations)) {
				ProductAttributes::where('product_id', $product->id)->forceDelete();
				foreach ($request->variations as $variationId => $attributeIds) {
					foreach ($attributeIds as $attributeId) {
						ProductAttributes::create([
							'product_id' => $product->id,
							'variation_id' => $variationId,
							'attribute_id' => $attributeId,
						]);
					}
				}
			}

			if ($request->has('images') && is_array($request->images)) {
				$oldImages = ProductImages::where('product_id', $product->id)->get();
				foreach ($oldImages as $oldImage) {
					if (is_array($oldImage->images)) {
						foreach ($oldImage->images as $imagePath) {
							$relativePath = str_replace('storage/', '', $imagePath);
							if (Storage::disk('public')->exists($relativePath)) {
								Storage::disk('public')->delete($relativePath);
							}
						}
					}
					$oldImage->forceDelete();
				}
				$images = [];
				foreach ($request->images as $image) {
					$fileName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
					$path = $image->storeAs('products', $fileName, 'public');
					$url = Storage::url($path);
					$images[] = $url;
				}

				ProductImages::create([
					'product_id' => $product->id,
					'images' => $images,
				]);
			}

			return ProductsResource::make($product->load([
				'category',
				'images',
				'discounts',
				'variations',
				'variations.attribute',
				'variations.attribute.group'
			]));
		});
	}

	public function deleteProduct(string|int $id): void
	{
		DB::transaction(function () use ($id) {
			Products::findOrFail($id)->delete();

			ProductAttributes::query()
				->where('product_id', $id)
				->delete();

			ProductDiscounts::query()
				->where('product_id', $id)
				->delete();

			ProductImages::query()
				->where('product_id', $id)
				->delete();
		});
	}
}

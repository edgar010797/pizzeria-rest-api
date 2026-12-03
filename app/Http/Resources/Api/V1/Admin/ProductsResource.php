<?php

namespace App\Http\Resources\Api\V1\Admin;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductsResource extends JsonResource
{
	/**
	 * Transform the resource into an array.
	 *
	 * @return array<string, mixed>
	 */
	public function toArray(Request $request): array
	{
		return [
			'id' => $this->id,
			'name' => $this->name,
			'pagetitle' => $this->pagetitle,
			'description' => $this->description,
			'price' => $this->price,
			'meta_title' => $this->meta_title,
			'meta_description' => $this->meta_description,
			'meta_keyword' => $this->meta_keyword,
			'category' => $this->relationLoaded('category') && $this->category && $this->category->exists() ? [
				'id' => $this->category->id,
				'name' => $this->category->name,
				'pagetitle' => $this->category->pagetitle,
				'description' => $this->category->description,
			] : [],
			'images' => $this->relationLoaded('images') && $this->images && $this->images->exists() ? $this->images->images : [],
			'discounts' => $this->whenLoaded('discounts', function () {
				return $this->discounts && $this->discounts->isNotEmpty() ? DiscountsResource::collection($this->discounts) : [];
			}, []),
			'variations' => $this->formatted_variations,
			'published' => $this->published,
		];
	}
}

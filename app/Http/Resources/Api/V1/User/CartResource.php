<?php

namespace App\Http\Resources\Api\V1\User;

use App\Http\Resources\Api\V1\Admin\DiscountsResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CartResource extends JsonResource
{
	/**
	 * Transform the resource into an array.
	 *
	 * @return array<string, mixed>
	 */
	public function toArray(Request $request): array
	{
		return  $this->relationLoaded('product') && !is_null($this->product) && $this->product && $this->product->exists ? [
			'cart_id' => $this->id,
			'product_id' => $this->product->id,
			'name' => $this->product->name,
			'description' => $this->product->description,
			'category' => $this->product->relationLoaded('category') && $this->product->category && $this->product->category->exists ? [
				'id' => $this->product->category->id,
				'name' => $this->product->category->name,
			] : [],
			'images' => $this->product->relationLoaded('images') && $this->product->images && $this->product->images->exists ? $this->product->images->images : [],
			'discount' => ($this->product->relationLoaded('active_discounts') && $this->product->active_discounts && $this->product->active_discounts->isNotEmpty())
				? DiscountsResource::collection($this->product->active_discounts)
				: [],
			'variation' => collect($this->product->formatted_variations)->firstWhere('variation_id', $this->variation_id),
			'quantity' => $this->quantity,
		] : [];
	}
}

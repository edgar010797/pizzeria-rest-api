<?php

namespace App\Http\Resources\Api\V1\Admin;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderProductsResource extends JsonResource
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
			'category' => $this->category,
			'name' => $this->name,
			'description' => $this->description,
			'attributes_description' => $this->attributes_description,
			'price' => $this->price,
			'quantity' => $this->quantity,
			'discount_amount' => $this->discount_amount,
			'discount_percentage' => $this->discount_percentage,
		];
	}
}

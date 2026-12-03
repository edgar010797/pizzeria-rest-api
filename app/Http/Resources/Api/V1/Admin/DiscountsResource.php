<?php

namespace App\Http\Resources\Api\V1\Admin;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DiscountsResource extends JsonResource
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
			'discount_amount' => $this->discount_amount,
			'discount_percentage' => $this->discount_percentage,
			'date_start' => $this->date_start,
			'date_end' => $this->date_end,
			'published' => $this->published,
		];
	}
}

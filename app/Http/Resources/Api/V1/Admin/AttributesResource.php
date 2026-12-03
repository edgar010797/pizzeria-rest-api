<?php

namespace App\Http\Resources\Api\V1\Admin;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Routing\Route;
use Illuminate\Http\Resources\Json\JsonResource;

class AttributesResource extends JsonResource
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
			'attribute_group_id' => $this->attribute_group_id,
			'value' => $this->value,
		];
	}
}

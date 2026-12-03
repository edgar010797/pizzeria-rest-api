<?php

namespace App\Services;

use App\Models\Attributes;
use App\Models\AttributeGroups;
use App\Models\ProductAttributes;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Api\V1\Admin\AttributesResource;
use App\Services\Interfaces\AttributesServiceInterface;
use App\Http\Requests\Api\V1\Admin\CreateAttributeRequest;
use App\Http\Requests\Api\V1\Admin\UpdateAttributeRequest;
use App\Http\Resources\Api\V1\Admin\AttributeGroupsResource;
use App\Http\Requests\Api\V1\Admin\CreateAttributeGroupsRequest;
use App\Http\Requests\Api\V1\Admin\UpdateAttributeGroupsRequest;

class AttributesService implements AttributesServiceInterface
{
	public function getAllAttributeGroups(): JsonResource
	{
		return AttributeGroupsResource::collection(
			AttributeGroups::all()
		);
	}

	public function getAttributeGroup(string|int $id): JsonResource
	{
		return AttributeGroupsResource::make(AttributeGroups::findOrFail($id));
	}

	public function createAttributeGroup(CreateAttributeGroupsRequest $request): JsonResource
	{
		return AttributeGroupsResource::make(
			AttributeGroups::create($request->all())
		);
	}

	public function updateAttributeGroup(UpdateAttributeGroupsRequest $request, string|int $id): JsonResource
	{
		$attributeGroup = AttributeGroups::findOrFail($id);
		$attributeGroup->update($request->all());
		return AttributeGroupsResource::make($attributeGroup);
	}

	public function deleteAttributeGroup(string|int $id): void
	{
		DB::transaction(function () use ($id) {
			AttributeGroups::findOrFail($id)->delete();
			Attributes::query()
				->where('attribute_group_id', $id)
				->delete();
			ProductAttributes::query()
				->where('attribute_id', $id)
				->delete();
		});
	}

	public function getAllAttributes(): JsonResource
	{
		return AttributesResource::collection(
			Attributes::all()
		);
	}

	public function createAttribute(CreateAttributeRequest $request): JsonResource
	{
		return AttributesResource::make(
			Attributes::create($request->all())
		);
	}

	public function getAttribute(string|int $id): JsonResource
	{
		return AttributesResource::make(Attributes::findOrFail($id));
	}

	public function updateAttribute(UpdateAttributeRequest $request, string|int $id): JsonResource
	{
		$attribute = Attributes::findOrFail($id);
		$attribute->update($request->all());
		return AttributesResource::make($attribute);
	}

	public function deleteAttribute(string|int $id): void
	{
		DB::transaction(function () use ($id) {
			Attributes::findOrFail($id)->delete();
			ProductAttributes::query()
				->where('attribute_id', $id)
				->delete();
		});
	}
}

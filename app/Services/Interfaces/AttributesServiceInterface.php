<?php

namespace App\Services\Interfaces;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Requests\Api\V1\Admin\CreateAttributeRequest;
use App\Http\Requests\Api\V1\Admin\UpdateAttributeRequest;
use App\Http\Requests\Api\V1\Admin\CreateAttributeGroupsRequest;
use App\Http\Requests\Api\V1\Admin\UpdateAttributeGroupsRequest;

interface AttributesServiceInterface
{
	public function getAllAttributeGroups(): JsonResource;
	public function getAttributeGroup(string|int $id): JsonResource;
	public function createAttributeGroup(CreateAttributeGroupsRequest $request): JsonResource;
	public function updateAttributeGroup(UpdateAttributeGroupsRequest $request, string|int $id): JsonResource;
	public function deleteAttributeGroup(string|int $id): void;
	public function getAllAttributes(): JsonResource;
	public function getAttribute(string|int $id): JsonResource;
	public function createAttribute(CreateAttributeRequest $request): JsonResource;
	public function updateAttribute(UpdateAttributeRequest $request, string|int $id): JsonResource;
	public function deleteAttribute(string|int $id): void;
}

<?php

namespace App\Http\Resources\Api\V1\Admin;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CategoriesResource extends JsonResource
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
            'meta_title' => $this->meta_title,
            'meta_description' => $this->meta_description,
            'meta_keyword' => $this->meta_keyword,
            'children' => $this->whenLoaded('children', function () {
                return $this->children && $this->children->isNotEmpty() ? CategoriesChildrenResource::collection($this->children) : [];
            }, []),
            'parent' => $this->relationLoaded('parent') && $this->parent && $this->parent->exists ? [
                'id' => $this->parent->id,
                'name' => $this->parent->name,
                'pagetitle' => $this->parent->pagetitle,
                'description' => $this->parent->description,
            ] : [],
            'published' => $this->published,
        ];
    }
}

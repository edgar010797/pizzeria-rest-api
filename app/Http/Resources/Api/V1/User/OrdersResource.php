<?php

namespace App\Http\Resources\Api\V1\User;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Routing\Route;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Api\V1\User\OrderProductsResource;

class OrdersResource extends JsonResource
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
            'home' => $this->home,
            'apartment' => $this->apartment,
            'entrance' => $this->entrance,
            'floor' => $this->floor,
            'street' => $this->street,
            'city' => $this->city,
            'name' => $this->name,
            'phone' => $this->phone,
            'comment' => $this->comment,
            'prepare_in_time' => $this->prepare_in_time,
            'paymentType' => $this->relationLoaded('paymentType') && $this->paymentType ? [
                'id' => $this->paymentType->id,
                'name' => $this->paymentType->name,
                'description' => $this->paymentType->description,
            ] : [],
            'deliveryType' => $this->relationLoaded('deliveryType') && $this->deliveryType ? [
                'id' => $this->deliveryType->id,
                'name' => $this->deliveryType->name,
                'description' => $this->deliveryType->description,
            ] : [],
            'orderStatus' => $this->relationLoaded('status') && $this->status ? [
                'id' => $this->status->id,
                'name' => $this->status->name,
                'description' => $this->status->description,
            ] : [],
            'products' => $this->whenLoaded('orderProducts', function () {
                return $this->orderProducts && $this->orderProducts->isNotEmpty() ? OrderProductsResource::collection($this->orderProducts) : [];
            }, []),
        ];
    }
}

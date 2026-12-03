<?php

namespace App\Services;

use App\Models\Discounts;
use App\Models\ProductDiscounts;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Services\Interfaces\DiscountsServiceInterface;
use App\Http\Resources\Api\V1\Admin\DiscountsResource;
use App\Http\Requests\Api\V1\Admin\CreateDiscountRequest;
use App\Http\Requests\Api\V1\Admin\UpdateDiscountsRequest;

class DiscountsService implements DiscountsServiceInterface
{
    public function getAllDiscounts(): JsonResource
    {
        return DiscountsResource::collection(
            Discounts::all()
        );
    }

    public function createDiscount(CreateDiscountRequest $request): JsonResource
    {
        return DiscountsResource::make(
            Discounts::create($request->all())
        );
    }

    public function getDiscount(string|int $id): JsonResource
    {
        return DiscountsResource::make(
            Discounts::findOrFail($id)
        );
    }

    public function updateDiscount(UpdateDiscountsRequest $request, string|int $id): JsonResource
    {
        $discount = Discounts::findOrFail($id);
        $discount->update($request->all());
        return DiscountsResource::make($discount);
    }

    public function deleteDiscount(string|int $id): void
    {
        DB::transaction(function () use ($id) {
            Discounts::findOrFail($id)->delete();
            ProductDiscounts::query()
                ->where('product_id', $id)
                ->delete();
        });
    }
}

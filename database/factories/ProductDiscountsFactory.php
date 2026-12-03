<?php

namespace Database\Factories;

use Carbon\Carbon;
use App\Models\Products;
use App\Models\Discounts;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ProductDiscounts>
 */
class ProductDiscountsFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [];
    }

    public function forProduct(Products $product): static
    {
        return $this->state(fn(array $attributes) => [
            'product_id' => $product->id,
        ]);
    }

    public function forDiscount(Discounts $discount): static
    {
        return $this->state(fn(array $attributes) => [
            'discount_id' => $discount->id,
        ]);
    }
}

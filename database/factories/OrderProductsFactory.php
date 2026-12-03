<?php

namespace Database\Factories;

use App\Models\Orders;
use App\Models\ProductDiscounts;
use App\Models\Products;
use App\Models\ProductAttributes;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\OrderProducts>
 */
class OrderProductsFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $isPercentage = fake()->boolean(60);

        return [
            'discount_amount' => $isPercentage ? null : fake()->randomFloat(0, 50, 200),
            'discount_percentage' => $isPercentage ? fake()->randomFloat(0, 5, 30) : null,
            'quantity' => fake()->numberBetween(0, 5),
            'price' => fake()->randomFloat(0, 50, 200),
            'attributes_description' => implode(",", fake()->words()),
        ];
    }

    public function forProduct(Products $product): static
    {
        return $this->state(fn(array $attributes) => [
            'name' => $product->name,
            'category' => $product->category->name,
            'description' => $product->description,
        ]);
    }

    public function forOrder(Orders $order): static
    {
        return $this->state(fn(array $attributes) => [
            'order_id' => $order->id,
        ]);
    }


    // public function forProductAttributes(ProductAttributes $productAttribute): static
    // {
    //     return $this->state(fn(array $attributes) => [
    //         'variation_id' => $product->category_id == 1 ? fake()->numberBetween(0, 7) : 1,
    //     ]);
    // }
}

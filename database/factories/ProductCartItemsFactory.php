<?php

namespace Database\Factories;

use App\Models\ProductAttributes;
use App\Models\Users;
use App\Models\Products;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Orders>
 */
class ProductCartItemsFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => Users::inRandomOrder()->first()->id,
            'quantity' => fake()->numberBetween(0, 5),
        ];
    }

    public function forProduct(Products $product): static
    {
        return $this->state(fn(array $attributes) => [
            'product_id' => $product->id,
            'variation_id' => ProductAttributes::query()
                ->where('product_id', $product->id)
                ->inRandomOrder()
                ->first()
                ->variation_id,
        ]);
    }
}

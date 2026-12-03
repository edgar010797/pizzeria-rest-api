<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\DeliveryTypes>
 */
class DeliveryTypesFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->unique()->word(),
            'description' => $this->faker->sentence(),
            'price' => $this->faker->randomNumber(3, false),
        ];
    }

    public function pickup(): static
    {
        return $this->state(fn(array $attributes) => [
            'name' => 'pickup',
            'description' => 'Самовывоз',
            'price' => 0,
        ]);
    }

    public function delivery(): static
    {
        return $this->state(fn(array $attributes) => [
            'name' => 'delivery',
            'description' => 'Доставка',
            'price' => 700,
        ]);
    }
}

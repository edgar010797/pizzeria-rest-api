<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\OrderStatuses>
 */
class OrderStatusesFactory extends Factory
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
        ];
    }

    public function newSt(): static
    {
        return $this->state(fn(array $attributes) => [
            'name' => 'new',
            'description' => 'Новый',
        ]);
    }

    public function processing(): static
    {
        return $this->state(fn(array $attributes) => [
            'name' => 'processing',
            'description' => 'В обработке',
        ]);
    }

    public function shipping(): static
    {
        return $this->state(fn(array $attributes) => [
            'name' => 'shipping',
            'description' => 'Доставка',
        ]);
    }

    public function completed(): static
    {
        return $this->state(fn(array $attributes) => [
            'name' => 'completed',
            'description' => 'Выполнен',
        ]);
    }

    public function cancelled(): static
    {
        return $this->state(fn(array $attributes) => [
            'name' => 'cancelled',
            'description' => 'Отменен',
        ]);
    }
}

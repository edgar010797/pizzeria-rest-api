<?php

namespace Database\Factories;

use App\Models\DeliveryTypes;
use App\Models\OrderStatuses;
use App\Models\PaymentTypes;
use App\Models\Users;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Orders>
 */
class OrdersFactory extends Factory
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
            'payment_type_id' => PaymentTypes::inRandomOrder()->first()->id,
            'order_status_id' => OrderStatuses::inRandomOrder()->first()->id,
            'delivery_type_id' => DeliveryTypes::inRandomOrder()->first()->id,
            'home' => fake()->randomNumber(2, true),
            'apartment' => fake()->randomNumber(2, true),
            'entrance' => fake()->randomDigitNotNull(),
            'floor' => fake()->randomDigitNotNull(),
            'street' => fake()->streetName(),
            'city' => fake()->city(),
            'name' => fake()->Name(),
            'phone' => fake()->phoneNumber(),
            'comment' => fake()->sentence(),
        ];
    }
}

<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Products;
use Carbon\Carbon;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ProductDiscounts>
 */
class DiscountsFactory extends Factory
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
			'date_start' => Carbon::now()->subDays(fake()->numberBetween(0, 10)),
			'date_end' => Carbon::now()->addDays(fake()->numberBetween(7, 60)),
			'published' => fake()->boolean(100), // 80% вероятность published=true
		];
	}
}

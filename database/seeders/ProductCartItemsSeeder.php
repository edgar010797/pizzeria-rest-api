<?php

namespace Database\Seeders;

use App\Models\Products;
use App\Models\ProductCartItems;
use Illuminate\Database\Seeder;

class ProductCartItemsSeeder extends Seeder
{
	/**
	 * Run the database seeds.
	 */
	public function run(): void
	{
		$pizzas = Products::inRandomOrder()->take(4)->get();
		foreach ($pizzas as $pizza) {
			ProductCartItems::factory()->forProduct($pizza)->create();
		}
	}
}

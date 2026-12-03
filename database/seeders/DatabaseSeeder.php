<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
	/**
	 * Run the database seeds.
	 */
	public function run(): void
	{
		$this->call([
			UsersSeeder::class,
			OrderStatusesSeeder::class,
			DeliveryTypesSeeder::class,
			PaymentTypesSeeder::class,
			CategoriesSeeder::class,
			AttributeGroupsSeeder::class,
			AttributesSeeder::class,
			ProductsSeeder::class,
			DiscountsSeeder::class,
			ProductDiscountsSeeder::class,
			ProductImagesSeeder::class,
			ProductAttributesSeeder::class,
			OrdersSeeder::class,
			OrderProductsSeeder::class,
			ProductCartItemsSeeder::class,
		]);
	}
}

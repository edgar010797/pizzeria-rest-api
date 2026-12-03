<?php

namespace Database\Seeders;

use App\Models\Orders;
use App\Models\Products;
use App\Models\OrderProducts;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class OrderProductsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $orders = Orders::all();

        foreach ($orders as $order) {
            $pizzas = Products::where('category_id', 1)->inRandomOrder()->take(4)->get();
            $others = Products::where('category_id', '>', 1)->inRandomOrder()->take(2)->get();
            foreach ($pizzas as $pizza) {
                OrderProducts::factory()->forProduct($pizza)->forOrder($order)->create();
            }
            foreach ($others as $other) {
                OrderProducts::factory()->forProduct($other)->forOrder($order)->create();
            }
        }
    }
}

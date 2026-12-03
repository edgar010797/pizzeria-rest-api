<?php

namespace Database\Seeders;

use App\Models\Products;
use App\Models\Discounts;
use Illuminate\Database\Seeder;
use App\Models\ProductDiscounts;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class ProductDiscountsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $discounts = Discounts::all();

        foreach ($discounts as $discount) {
            $product = Products::where('category_id', 1)->inRandomOrder()->first();
            ProductDiscounts::factory()->forProduct($product)->forDiscount($discount)->create();
        }
    }
}

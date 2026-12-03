<?php

namespace Database\Seeders;

use App\Models\ProductImages;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Products;

class ProductImagesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $ids = Products::pluck('id');
        foreach ($ids as $id) {
            $images = [];
            for ($i = 0; $i < 5; $i++) {
                $images[] = fake()->unique()->imageUrl(800, 600, null, true, null, false, 'jpeg');
            }

            ProductImages::create([
                'product_id' => $id,
                'images' => $images
            ]);
        }
    }
}

<?php

namespace Database\Seeders;

use App\Models\Products;
use App\Models\Attributes;
use Illuminate\Database\Seeder;
use App\Models\ProductAttributes;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class ProductAttributesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 'Ширина пиццы',
        // 'Толщина пиццы',
        // 'Вес',
        // 'Объём',
        // 'Цена вариации',

        $products = Products::all();

        foreach ($products as $key => $product) {
            $variationCount = $product->category_id == 1 ? 6 : 1;
            for ($variationNum = 1; $variationNum <= $variationCount; $variationNum++) {
                $attributesForVariation = $this->getAttributesForVariation($product->category_id, $variationNum);
                if ($attributesForVariation) {
                    //
                    foreach ($attributesForVariation as $key => $attributeId) {
                        ProductAttributes::create([
                            'product_id' => $product->id,
                            'variation_id' => $variationNum,
                            'attribute_id' => $attributeId,
                        ]);
                    }
                }
            }
        }
    }

    private function getAttributesForVariation(int $categoryId, int $variationNum): array
    {
        if ($categoryId == 1) { // Пиццы
            return match ($variationNum) {
                1 => [1, 4, 10, 13], // 25 см, традиционное, 430 гр., 1000 руб.
                2 => [1, 5, 11, 13], // 25 см, тонкое, 300 гр., 1000 руб.
                3 => [2, 4, 7, 14], // 30 см, традиционное, 530 гр., 800 руб.
                4 => [2, 5, 8, 14], // 30 см, тонкое, 370 гр., 800 руб.
                5 => [3, 4, 6, 15], // 40 см, традиционное, 1070 гр., 500 руб.
                6 => [3, 5, 9, 15], // 40 см, тонкое, 770 гр., 500 руб.
                default => [1, 4, 10, 13],
            };
        } elseif ($categoryId == 2) { // Десерты
            return match ($variationNum) {
                1 => [11], // 300 гр.
                default => [12, 16],
            };
        } elseif ($categoryId == 3) { // Напитки
            return match ($variationNum) {
                1 => [12], // 0.5 л
                default => [12, 16],
            };
        }

        return [];
    }
}

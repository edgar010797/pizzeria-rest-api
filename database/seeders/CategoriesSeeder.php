<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Categories;

class CategoriesSeeder extends Seeder
{
    private $data = [
        [
            'parent_id' => 0,
            'name' => 'Пиццы',
            'pagetitle' => 'Пиццы в Самаре',
            'description' => 'У нас вы найдете классические и авторские пиццы на тонком тесте с хрустящей корочкой. Щедрые начинки и расплавленный сыр гарантируют по-настоящему насыщенный вкус в каждом кусочке.',
            'meta_title' => "Заказать пиццу в Самаре",
            'meta_description' => "Заказать пиццу в Самаре недорого",
            'meta_keyword' => "пицца",
            'published' => true,
        ],
        [
            'parent_id' => 0,
            'name' => 'Десерты',
            'pagetitle' => 'Десерты в Самаре',
            'description' => 'Наши десерты — это нежный финал трапезы, приготовленный вручную. От воздушного чизкейка до классического тирамису — здесь каждый найдет сладкое удовольствие по вкусу.',
            'meta_title' => "Заказать десерт в Самаре",
            'meta_description' => "Заказать десерт в Самаре недорого",
            'meta_keyword' => "десерты",
            'published' => true,
        ],
        [
            'parent_id' => 0,
            'name' => 'Напитки',
            'pagetitle' => 'Напитки в Самаре',
            'description' => 'Освежающие лимонады, ароматный свежесваренный кофе или согревающие чаи — идеальное дополнение к любому блюду. Мы поможем создать идеальную пару к вашему заказу.',
            'meta_title' => "Заказать напитки в Самаре",
            'meta_description' => "Заказать напитки в Самаре недорого",
            'meta_keyword' => "напитки",
            'published' => true,
        ]
    ];

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach ($this->data as $key => $value) {
            Categories::create($value);
        }
    }
}

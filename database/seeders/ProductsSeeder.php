<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Products;
use Illuminate\Support\Str;

class ProductsSeeder extends Seeder
{
    private $pizzas = [
        [
            'name' => 'Маргарита',
            'price' => null,
            'description' => 'Классическая пицца с томатным соусом, сыром моцарелла и свежим базиликом. Итальянская классика.',
            'meta_title' => 'Пицца Маргарита - классическая итальянская',
        ],
        [
            'name' => 'Пепперони',
            'price' => null,
            'description' => 'Острая пицца с колбасками пепперони, сыром моцарелла и томатным соусом. Для любителей острого.',
            'meta_title' => 'Пицца Пепперони с острой колбаской',
        ],
        [
            'name' => 'Четыре сыра',
            'price' => null,
            'description' => 'Нежная пицца с четырьмя видами сыра: моцарелла, горгонзола, пармезан и эмменталь. Сырное наслаждение.',
            'meta_title' => 'Пицца Четыре сыра - сырное ассорти',
        ],
        [
            'name' => 'Гавайская',
            'price' => null,
            'description' => 'Пицца с курицей, ананасами, сыром моцарелла и соусом. Сладковатый вкус с тропическими нотками.',
            'meta_title' => 'Пицца Гавайская с курицей и ананасом',
        ],
        [
            'name' => 'Мясная',
            'price' => null,
            'description' => 'Сытная пицца с беконом, ветчиной, пепперони, говядиной и сыром моцарелла. Для настоящих мясоедов.',
            'meta_title' => 'Мясная пицца - ассорти мясных ингредиентов',
        ],
        [
            'name' => 'Вегетарианская',
            'price' => null,
            'description' => 'Легкая пицца с болгарским перцем, помидорами, луком, маслинами, грибами и сыром моцарелла.',
            'meta_title' => 'Вегетарианская пицца - полезно и вкусно',
        ],
        [
            'name' => 'Диабло',
            'price' => null,
            'description' => 'Очень острая пицца с салями, перцем халапеньо, острым перцем и соусом чили. Осторожно, огонь!',
            'meta_title' => 'Острая пицца Диабло для смелых',
        ],
        [
            'name' => 'Карбонара',
            'price' => null,
            'description' => 'Пицца с беконом, сливочным соусом, сыром пармезан и яйцом. Нежный сливочный вкус.',
            'meta_title' => 'Пицца Карбонара с беконом и сливочным соусом',
        ],
        [
            'name' => 'Морепродукты',
            'price' => null,
            'description' => 'Пицца с креветками, кальмарами, мидиями, сыром моцарелла и соусом маринара. Морской бриз.',
            'meta_title' => 'Пицца с морепродуктами - дары моря',
        ],
        [
            'name' => 'Барбекю',
            'price' => null,
            'description' => 'Пицца с курицей гриль, беконом, луком, соусом барбекю и сыром моцарелла. Дымный аромат.',
            'meta_title' => 'Пицца Барбекю с дымным ароматом',
        ],
    ];

    private $desserts = [
        [
            'name' => 'Тирамису',
            'price' => 320,
            'description' => 'Классический итальянский десерт с кофейной пропиткой, сыром маскарпоне и какао. Нежное наслаждение.',
            'meta_title' => 'Тирамису - итальянский кофейный десерт',
        ],
        [
            'name' => 'Чизкейк Нью-Йорк',
            'price' => 350,
            'description' => 'Кремовый чизкейк на песочной основе. Классика американской кухни.',
            'meta_title' => 'Чизкейк Нью-Йорк - кремовая классика',
        ],
        [
            'name' => 'Брауни',
            'price' => 280,
            'description' => 'Шоколадный пирог с орехами, влажный внутри с хрустящей корочкой. Шоколадная мечта.',
            'meta_title' => 'Шоколадный брауни с орехами',
        ],
        [
            'name' => 'Морковный торт',
            'price' => 300,
            'description' => 'Влажный торт с морковью, орехами и корицей, покрытый сливочным сыром. Полезное удовольствие.',
            'meta_title' => 'Морковный торт с кремом из сыра',
        ],
        [
            'name' => 'Эклеры',
            'price' => 180,
            'description' => 'Нежные заварные пирожные с ванильным кремом и шоколадной глазурью. Французская классика.',
            'meta_title' => 'Эклеры с заварным кремом',
        ],
    ];

    private $drinks = [
        [
            'name' => 'Кока-Кола',
            'price' => 150,
            'description' => 'Классический газированный напиток. Освежающий вкус.',
            'meta_title' => 'Кока-Кола - классический газированный напиток',
        ],
        [
            'name' => 'Апельсиновый сок',
            'price' => 200,
            'description' => 'Свежевыжатый апельсиновый сок. Натуральный, без добавок.',
            'meta_title' => 'Апельсиновый сок свежевыжатый',
        ],
        [
            'name' => 'Мохито безалкогольный',
            'price' => 250,
            'description' => 'Освежающий напиток с лаймом, мятой, сахаром и содовой. Летняя свежесть.',
            'meta_title' => 'Мохито безалкогольный - мятная свежесть',
        ],
        [
            'name' => 'Латте',
            'price' => 220,
            'description' => 'Кофейный напиток с молоком и молочной пенкой. Нежный кофейный вкус.',
            'meta_title' => 'Латте - кофе с молоком',
        ],
        [
            'name' => 'Чай зеленый',
            'price' => 120,
            'description' => 'Свежезаваренный зеленый чай. Полезный и тонизирующий напиток.',
            'meta_title' => 'Зеленый чай - тонизирующий напиток',
        ],
    ];

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach ($this->pizzas as $pizza) {
            Products::create([
                'category_id' => 1,
                'name' => $pizza['name'],
                'pagetitle' => "Заказать пиццу {$pizza['name']} с доставкой",
                'description' => $pizza['description'],
                'price' => $pizza['price'],
                'meta_title' => $pizza['meta_title'],
                'meta_description' => "{$pizza['description']} Заказывайте с доставкой на дом. Быстрая доставка, горячая пицца.",
                'meta_keyword' => Str::slug($pizza['name'], ', ') . ', пицца, доставка, заказ, еда',
                'published' => true,
            ]);
        }

        foreach ($this->desserts as $dessert) {
            Products::create([
                'category_id' => 2,
                'name' => $dessert['name'],
                'pagetitle' => "Заказать {$dessert['name']} с доставкой",
                'description' => $dessert['description'],
                'price' => $dessert['price'],
                'meta_title' => $dessert['meta_title'],
                'meta_description' => "{$dessert['description']} Идеальное завершение трапезы. Доставка десертов.",
                'meta_keyword' => Str::slug($dessert['name'], ', ') . ', десерт, сладкое, заказ, доставка',
                'published' => true,
            ]);
        }

        foreach ($this->drinks as $drink) {
            Products::create([
                'category_id' => 3,
                'name' => $drink['name'],
                'pagetitle' => "Заказать {$drink['name']} с доставкой",
                'description' => $drink['description'],
                'price' => $drink['price'],
                'meta_title' => $drink['meta_title'],
                'meta_description' => "{$drink['description']} Отличное дополнение к заказу. Быстрая доставка.",
                'meta_keyword' => Str::slug($drink['name'], ', ') . ', напиток, заказ, доставка',
                'published' => true,
            ]);
        }
    }
}

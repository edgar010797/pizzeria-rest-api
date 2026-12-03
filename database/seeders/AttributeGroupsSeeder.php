<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\AttributeGroups;

class AttributeGroupsSeeder extends Seeder
{
    private $data = [
        [
            'name' => 'Ширина пиццы',
        ],
        [
            'name' => 'Толщина пиццы',
        ],
        [
            'name' => 'Вес',
        ],
        [
            'name' => 'Объём',
        ],
        [
            'name' => 'Цена вариации',
        ],
    ];

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach ($this->data as $key => $value) {
            AttributeGroups::create($value);
        }
    }
}

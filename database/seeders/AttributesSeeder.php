<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Attributes;

class AttributesSeeder extends Seeder
{
    private $data = [
        [
            'attribute_group_id' => 1,
            'value' => '25 см',
        ],
        [
            'attribute_group_id' => 1,
            'value' => '30 см',
        ],
        [
            'attribute_group_id' => 1,
            'value' => '40 см',
        ],
        [
            'attribute_group_id' => 2,
            'value' => 'Традиционное',
        ],
        [
            'attribute_group_id' => 2,
            'value' => 'Тонкое',
        ],
        [
            'attribute_group_id' => 3,
            'value' => '1070 гр.',
        ],
        [
            'attribute_group_id' => 3,
            'value' => '530 гр.',
        ],
        [
            'attribute_group_id' => 3,
            'value' => '370 гр.',
        ],
        [
            'attribute_group_id' => 3,
            'value' => '770 гр.',
        ],
        [
            'attribute_group_id' => 3,
            'value' => '430 гр.',
        ],
        [
            'attribute_group_id' => 3,
            'value' => '300 гр.',
        ],
        [
            'attribute_group_id' => 4,
            'value' => '0.5 л',
        ],
        [
            'attribute_group_id' => 5,
            'value' => 1000,
        ],
        [
            'attribute_group_id' => 5,
            'value' => 800,
        ],
        [
            'attribute_group_id' => 5,
            'value' => 500,
        ],
        [
            'attribute_group_id' => 5,
            'value' => 100,
        ],
    ];

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach ($this->data as $key => $value) {
            Attributes::create($value);
        }
    }
}

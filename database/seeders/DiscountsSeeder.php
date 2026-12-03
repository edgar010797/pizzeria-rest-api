<?php

namespace Database\Seeders;

use App\Models\Products;
use App\Models\Discounts;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DiscountsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Discounts::factory(10)->create();
    }
}

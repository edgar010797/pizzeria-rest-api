<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\OrderStatuses;

class OrderStatusesSeeder extends Seeder
{

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        OrderStatuses::factory()->newSt()->create();
        OrderStatuses::factory()->processing()->create();
        OrderStatuses::factory()->shipping()->create();
        OrderStatuses::factory()->completed()->create();
        OrderStatuses::factory()->cancelled()->create();
    }
}

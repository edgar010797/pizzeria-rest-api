<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\DeliveryTypes;

class DeliveryTypesSeeder extends Seeder
{

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DeliveryTypes::factory()->pickup()->create();
        DeliveryTypes::factory()->delivery()->create();
    }
}

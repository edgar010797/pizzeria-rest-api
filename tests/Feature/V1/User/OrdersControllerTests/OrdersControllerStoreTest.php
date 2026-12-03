<?php

namespace Tests\Feature\V1\User;

use Tests\TestCase;
use App\Models\Users;
use App\Models\Orders;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class OrdersControllerStoreTest extends TestCase
{
    public function test_orders_store_expect_http_created_and_returns_correct_structure(): void
    {
        $data = [
            'home' => 2,
            'apartment' => 45,
            'entrance' => 1,
            'floor' => 5,
            'street' => 'Партизанская',
            'city' => 'Самара',
            'name' => 'Игорь',
            'phone' => '+79608089442',
            'comment' => 'Домофон не работает',
            'prepare_in_time' => '2026-01-18 02:29:54',
            'paymentType' => 'card',
            'deliveryType' => 'pickup',
            'products' => [
                [
                    'product_id' => 1,
                    'variation_id' => 1,
                    'quantity' => 2,
                    'price' => 200
                ]
            ]
        ];
        $this->user = Users::find(Orders::first()->user_id);
        $response = $this->actingAs($this->user)->postJson(route('v1.orders.store', $data));
        $response->assertCreated();
        $response->assertJsonStructure([
            'message',
            'data' => [
                'order_number',
            ],
        ]);
    }
}

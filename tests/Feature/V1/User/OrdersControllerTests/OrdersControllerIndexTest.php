<?php

namespace Tests\Feature\V1\User;

use Tests\TestCase;
use App\Models\Users;
use App\Models\Orders;
use App\Models\OrderProducts;
use Tymon\JWTAuth\Facades\JWTAuth;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;


class OrdersControllerIndexTest extends TestCase
{
    use RefreshDatabase;

    public function test_orders_index_expect_http_ok_and_returns_correct_structure(): void
    {
        $this->user = Users::find(Orders::first()->user_id);
        $response = $this->actingAs($this->user)->getJson(route('v1.orders.index'));
        $response->assertOk();
        $response->assertJsonStructure([
            'data' => [
                '*' => [
                    'id',
                    'home',
                    'apartment',
                    'entrance',
                    'floor',
                    'street',
                    'city',
                    'name',
                    'phone',
                    'comment',
                    'prepare_in_time',
                    'paymentType' => [
                        'id',
                        'name',
                        'description'
                    ],
                    'deliveryType' => [
                        'id',
                        'name',
                        'description'
                    ],
                    'orderStatus' => [
                        'id',
                        'name',
                        'description'
                    ],
                    'products' => [
                        '*' => [
                            'id',
                            'category',
                            'name',
                            'description',
                            'attributes_description',
                            'price',
                            'quantity',
                            'discount_amount',
                            'discount_percentage',
                        ]
                    ]
                ]
            ],
            'meta' => [
                'total'
            ]
        ]);
    }
}

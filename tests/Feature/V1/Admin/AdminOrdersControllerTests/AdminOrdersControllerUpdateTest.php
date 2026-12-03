<?php

namespace Tests\Feature\V1\Admin\AdminOrdersControllerTests;

use Tests\TestCase;
use App\Models\Orders;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AdminOrdersControllerUpdateTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_orders_update_expect_http_accepted_and_returns_correct_structure(): void
    {
        $response = $this->actingAs($this->admin)->putJson(route('v1.admin.orders.update', 1), [
            'order_status_id' => 2,
        ]);
        $response->assertAccepted();
        $response->assertJsonStructure([
            'message',
            'data' => [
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
                    'description',
                ],
                'deliveryType' => [
                    'id',
                    'name',
                    'description',
                ],
                'orderStatus' => [
                    'id',
                    'name',
                    'description',
                ],
                'user' => [
                    'id',
                    'name',
                    'email',
                    'firstname',
                    'lastname',
                    'phone',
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
                    ],
                ],
            ],
        ]);
    }

    public function test_admin_orders_update_expect_http_not_found_and_returns_error(): void
    {
        Orders::truncate();
        $response = $this->actingAs($this->admin)->putJson(route('v1.admin.orders.update', 1), [
            'order_status_id' => 2,
        ]);
        $response->assertNotFound();
        $response->assertJsonStructure([
            'error'
        ]);
    }

    public function test_admin_orders_update_expect_http_forbidden_and_returns_error(): void
    {
        $response = $this->actingAs($this->user)->putJson(route('v1.admin.orders.update', 1), [
            'order_status_id' => 2,
        ]);
        $response->assertForbidden();
        $response->assertJsonStructure([
            'error'
        ]);
    }

    public function test_admin_orders_update_expect_http_unauthorized_and_returns_error(): void
    {
        $response = $this->putJson(route('v1.admin.orders.update', 1), [
            'order_status_id' => 2,
        ]);
        $response->assertUnauthorized();
        $response->assertJsonStructure([
            'error'
        ]);
    }
}

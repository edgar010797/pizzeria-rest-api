<?php

namespace Tests\Feature\V1\Admin\AdminOrdersControllerTests;

use Tests\TestCase;
use App\Models\Orders;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AdminOrdersControllerShowTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_orders_show_expect_http_ok_and_returns_correct_structure(): void
    {
        $response = $this->actingAs($this->admin)->getJson(route('v1.admin.orders.show', 1));
        $response->assertOk();
        $response->assertJsonStructure([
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

    public function test_admin_orders_show_expect_http_not_found_and_returns_error(): void
    {
        Orders::truncate();
        $response = $this->actingAs($this->admin)->getJson(route('v1.admin.orders.show', 1));
        $response->assertNotFound();
        $response->assertJsonStructure([
            'error'
        ]);
    }

    public function test_admin_orders_show_expect_http_forbidden_and_returns_error(): void
    {
        $response = $this->actingAs($this->user)->getJson(route('v1.admin.orders.show', 1));
        $response->assertForbidden();
        $response->assertJsonStructure([
            'error'
        ]);
    }
}

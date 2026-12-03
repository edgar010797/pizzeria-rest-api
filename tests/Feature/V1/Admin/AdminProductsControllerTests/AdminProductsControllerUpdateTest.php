<?php

namespace Tests\Feature\V1\Admin\AdminProductsControllerTests;

use Tests\TestCase;
use App\Models\Products;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AdminProductsControllerUpdateTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_products_update_expect_http_accepted_and_returns_correct_structure(): void
    {
        $response = $this->actingAs($this->admin)->putJson(route('v1.admin.products.update', 1), [
            'name' => 'Тестовый товар',
        ]);
        $response->assertAccepted();
        $response->assertJsonStructure([
            'message',
            'data' => [
                'id',
                'name',
                'pagetitle',
                'description',
                'price',
                'meta_title',
                'meta_description',
                'meta_keyword',
                'category' => [
                    'id',
                    'name',
                    'pagetitle',
                    'description',
                ],
                'images',
                'discounts' => [
                    '*' => [
                        'discount_amount',
                        'discount_percentage',
                        'date_start',
                        'date_end',
                    ],
                ],
                'variations' => [
                    '*' => [
                        'variation_id',
                        'attributes' => [
                            '*' => [
                                'value',
                                'group',
                            ],
                        ],
                    ],
                ],
                'published',
            ],
        ]);
    }

    public function test_admin_products_update_expect_http_not_found_and_returns_error(): void
    {
        Products::truncate();
        $response = $this->actingAs($this->admin)->putJson(route('v1.admin.products.update', 1), [
            'name' => 'Тестовый товар',
        ]);
        $response->assertNotFound();
        $response->assertJsonStructure([
            'error'
        ]);
    }

    public function test_admin_products_update_expect_http_forbidden_and_returns_error(): void
    {
        $response = $this->actingAs($this->user)->putJson(route('v1.admin.products.update', 1), [
            'name' => 'Тестовый товар',
        ]);
        $response->assertForbidden();
        $response->assertJsonStructure([
            'error'
        ]);
    }

    public function test_admin_products_update_expect_http_unauthorized_and_returns_error(): void
    {
        $response = $this->putJson(route('v1.admin.products.update', 1), [
            'name' => 'Тестовый товар',
        ]);
        $response->assertUnauthorized();
        $response->assertJsonStructure([
            'error'
        ]);
    }
}

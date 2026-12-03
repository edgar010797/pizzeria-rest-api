<?php

namespace Tests\Feature\V1\Admin\AdminProductsControllerTests;

use Tests\TestCase;
use App\Models\Products;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AdminProductsControllerIndexTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_products_index_expect_http_ok_and_returns_correct_structure(): void
    {
        $response = $this->actingAs($this->admin)->getJson(route('v1.admin.products.index'));
        $response->assertOk();
        $response->assertJsonStructure([
            'data' => [
                '*' => [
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
            ],
            'meta' => [
                'total'
            ]
        ]);
    }

    public function test_admin_products_index_expect_http_forbidden_and_returns_error(): void
    {
        $response = $this->actingAs($this->user)->getJson(route('v1.admin.products.index'));
        $response->assertForbidden();
        $response->assertJsonStructure([
            'error'
        ]);
    }
}

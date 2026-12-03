<?php

namespace Tests\Feature\V1\User\ProductsControllerTests;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ProductsControllerShowTest extends TestCase
{
    use RefreshDatabase;

    public function test_products_show_expect_http_ok_and_returns_correct_structure(): void
    {
        $response = $this->getJson(route('v1.products.show', 1));
        $response->assertOk();
        $response->assertJsonStructure([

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
                        'date_end'
                    ]
                ],
                'variations' => [
                    '*' => [
                        'variation_id',
                        'attributes' => [
                            '*' => [
                                'value',
                                'group'
                            ]
                        ]
                    ]
                ]
            ]
        ]);
    }

    public function test_products_show_expect_http_not_found_and_returns_error(): void
    {
        $response = $this->getJson(route('v1.products.show', 0));
        $response->assertNotFound();
        $response->assertJsonStructure([

            'error'
        ]);
    }
}

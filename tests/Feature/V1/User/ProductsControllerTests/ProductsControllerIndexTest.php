<?php

namespace Tests\Feature\V1\User;

use Tests\TestCase;
use App\Models\Products;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ProductsControllerIndexTest extends TestCase
{
    use RefreshDatabase;

    public function test_products_index_expect_http_ok_and_returns_correct_structure(): void
    {
        $response = $this->getJson(route('v1.products.index'));
        $response->assertOk();
        $response->assertJsonCount(20, 'data');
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
            ],
            'meta' => [
                'total'
            ]
        ]);
    }
}

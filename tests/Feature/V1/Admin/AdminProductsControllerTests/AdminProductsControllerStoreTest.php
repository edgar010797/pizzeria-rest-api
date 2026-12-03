<?php

namespace Tests\Feature\V1\Admin\AdminProductsControllerTests;

use Tests\TestCase;
use Illuminate\Http\Testing\File;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AdminProductsControllerStoreTest extends TestCase
{
    use RefreshDatabase;

    private function fakeProductData()
    {
        return [
            'category_id' => 1,
            'name' => 'Тестовый товар',
            'pagetitle' => 'Тестовый товар - лучший в категории',
            'description' => 'Подробное описание тестового товара',
            'price' => 999,
            'meta_title' => 'Тестовый товар - купить недорого',
            'meta_description' => 'Купить тестовый товар по выгодной цене',
            'meta_keyword' => 'ест, товар, пример',
            'published' => 1,
            'variations' => [
                [1, 4, 6, 13],
                [3, 5, 7, 14]
            ],
            'discounts' => [1, 3]
        ];
    }

    public function test_admin_products_store_expect_http_created_and_returns_correct_structure(): void
    {
        $data = $this->fakeProductData();
        $response = $this->actingAs($this->admin)->postJson(route('v1.admin.products.store', $data));
        $response->assertCreated();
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

    public function test_admin_products_store_expect_http_unprocessable_and_returns_message_and_errors(): void
    {
        $response = $this->actingAs($this->admin)->postJson(route('v1.admin.products.store', [
            'category_id' => 1,
            'name1' => 'Тестовый товар',
            'pagetitle' => 'Тестовый товар - лучший в категории',
        ]));

        $response->assertUnprocessable();
        $response->assertJsonStructure([
            'message',
            'errors' => [],
        ]);
    }

    public function test_admin_products_store_expect_http_forbidden_and_returns_error(): void
    {
        $data = $this->fakeProductData();
        $response = $this->actingAs($this->user)->postJson(route('v1.admin.products.store', $data));
        $response->assertForbidden();
        $response->assertJsonStructure([
            'error'
        ]);
    }

    public function test_admin_products_store_expect_http_unauthorized_and_returns_error(): void
    {
        $data = $this->fakeProductData();
        $response = $this->postJson(route('v1.admin.products.store', $data));
        $response->assertUnauthorized();
        $response->assertJsonStructure([
            'error'
        ]);
    }
}

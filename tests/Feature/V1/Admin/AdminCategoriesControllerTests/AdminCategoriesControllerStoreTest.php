<?php

namespace Tests\Feature\V1\Admin\AdminCategoriesControllerTests;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class AdminCategoriesControllerStoreTest extends TestCase
{
    use RefreshDatabase;

    private function fakeCategoryData()
    {
        return [
            'parent_id' => 3,
            'name' => 'Лимонады обновленные',
            'pagetitle' => 'Лимонады в Самаре - обновленный заголовок',
            'description' => 'Новое описание к странице с лимонадами',
            'meta_title' => 'Купить лимонады в Самаре | Лучшие цены',
            'meta_description' => 'Купить лимонады в Самаре с доставкой',
            'meta_keyword' => 'лимонады, газировка, напитки',
            'published' => true
        ];
    }

    public function test_admin_categories_store_expect_http_created_and_returns_correct_structure(): void
    {
        $data = $this->fakeCategoryData();
        $response = $this->actingAs($this->admin)->postJson(route('v1.admin.categories.store', $data));
        $response->assertCreated();
        $response->assertJsonStructure([
            'message',
            'data' => [
                'id',
                'name',
                'pagetitle',
                'description',
                'meta_title',
                'meta_description',
                'meta_keyword',
                'children',
                'parent',
                'published',
            ],
        ]);
    }

    public function test_admin_categories_store_expect_http_unprocessable_and_returns_message_and_errors(): void
    {
        $data = $this->fakeCategoryData();
        $response = $this->actingAs($this->admin)->postJson(route('v1.admin.categories.store', [
            'parent_id' => 3,
            'name1' => 'Лимонады обновленные',
        ]));
        $response->assertUnprocessable();
        $response->assertJsonStructure([
            'message',
            'errors' => [],
        ]);
    }

    public function test_admin_categories_store_expect_http_forbidden_and_returns_error(): void
    {
        $data = $this->fakeCategoryData();
        $response = $this->actingAs($this->user)->postJson(route('v1.admin.categories.store', $data));
        $response->assertForbidden();
        $response->assertJsonStructure([
            'error'
        ]);
    }

    public function test_admin_categories_store_expect_http_unauthorized_and_returns_error(): void
    {
        $data = $this->fakeCategoryData();
        $response = $this->postJson(route('v1.admin.categories.store', $data));
        $response->assertUnauthorized();
        $response->assertJsonStructure([
            'error'
        ]);
    }
}

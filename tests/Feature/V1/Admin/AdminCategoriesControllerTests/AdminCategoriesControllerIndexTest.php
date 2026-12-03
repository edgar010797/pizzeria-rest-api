<?php

namespace Tests\Feature\V1\Admin\AdminCategoriesControllerTests;

use Tests\TestCase;
use App\Models\Categories;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AdminCategoriesControllerIndexTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_categories_index_expect_http_ok_and_returns_correct_structure(): void
    {
        $response = $this->actingAs($this->admin)->getJson(route('v1.admin.categories.index'));
        $response->assertOk();
        $response->assertJsonStructure([
            'data' => [
                '*' => [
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
            ],
            'meta' => [
                'total'
            ]
        ]);
    }

    public function test_admin_categories_index_expect_http_forbidden_and_returns_error(): void
    {
        $response = $this->actingAs($this->user)->getJson(route('v1.admin.categories.index'));
        $response->assertForbidden();
        $response->assertJsonStructure([
            'error'
        ]);
    }
}

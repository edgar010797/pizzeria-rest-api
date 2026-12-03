<?php

namespace Tests\Feature\V1\Admin\AdminCategoriesControllerTests;

use Tests\TestCase;
use App\Models\Categories;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AdminCategoriesControllerUpdateTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_categories_update_expect_http_accepted_and_returns_correct_structure(): void
    {
        $response = $this->actingAs($this->admin)->putJson(route('v1.admin.categories.update', 1), [
            'name' => 'Лимонады обновленные',
        ]);
        $response->assertAccepted();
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

    public function test_admin_categories_update_expect_http_not_found_and_returns_error(): void
    {
        Categories::truncate();
        $response = $this->actingAs($this->admin)->putJson(route('v1.admin.categories.update', 1), [
            'name' => 'Лимонады обновленные',
        ]);
        $response->assertNotFound();
        $response->assertJsonStructure([
            'error'
        ]);
    }

    public function test_admin_categories_update_expect_http_forbidden_and_returns_error(): void
    {
        $response = $this->actingAs($this->user)->putJson(route('v1.admin.categories.update', 1), [
            'name' => 'Лимонады обновленные',
        ]);
        $response->assertForbidden();
        $response->assertJsonStructure([
            'error'
        ]);
    }

    public function test_admin_categories_update_expect_http_unauthorized_and_returns_error(): void
    {
        $response = $this->putJson(route('v1.admin.categories.update', 1), [
            'name' => 'Лимонады обновленные',
        ]);
        $response->assertUnauthorized();
        $response->assertJsonStructure([
            'error'
        ]);
    }
}

<?php

namespace Tests\Feature\V1\Admin\AdminCategoriesControllerTests;

use Tests\TestCase;
use App\Models\Categories;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AdminCategoriesControllerDestroyTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_categories_destroy_expect_http_ok_and_returns_correct_structure(): void
    {
        $response = $this->actingAs($this->admin)->deleteJson(route('v1.admin.categories.destroy', 1));
        $response->assertOk();
        $response->assertJsonStructure([
            'message'
        ]);
    }

    public function test_admin_categories_destroy_expect_http_not_found_and_returns_error(): void
    {
        Categories::truncate();
        $response = $this->actingAs($this->admin)->deleteJson(route('v1.admin.categories.destroy', 1));
        $response->assertNotFound();
        $response->assertJsonStructure([
            'error'
        ]);
    }

    public function test_admin_categories_destroy_expect_http_forbidden_and_returns_error(): void
    {
        $response = $this->actingAs($this->user)->deleteJson(route('v1.admin.categories.destroy', 1));
        $response->assertForbidden();
        $response->assertJsonStructure([
            'error'
        ]);
    }

    public function test_admin_categories_destroy_expect_http_unauthorized_and_returns_error(): void
    {
        $response = $this->deleteJson(route('v1.admin.categories.destroy', 1));
        $response->assertUnauthorized();
        $response->assertJsonStructure([
            'error'
        ]);
    }
}

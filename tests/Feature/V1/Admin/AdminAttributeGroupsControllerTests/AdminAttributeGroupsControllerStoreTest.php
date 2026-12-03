<?php

namespace Tests\Feature\V1\Admin\AdminAttributeGroupsControllerTests;

use Tests\TestCase;
use App\Models\Users;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AdminAttributeGroupsControllerStoreTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_attribute_groups_store_expect_http_created_and_returns_correct_structure(): void
    {
        $response = $this->actingAs($this->admin)->postJson(route('v1.admin.attribute_groups.store', [
            'name' => 'Тестовая группа атрибутов',
        ]));
        $response->assertCreated();
        $response->assertJsonStructure([
            'message',
            'data' => [
                'id',
                'name'
            ],
        ]);
    }

    public function test_admin_attribute_groups_store_expect_http_unprocessable_and_returns_message_and_errors(): void
    {
        $response = $this->actingAs($this->admin)->postJson(route('v1.admin.attribute_groups.store', [
            'name234' => 'Тестовая группа атрибутов',
        ]));

        $response->assertUnprocessable();
        $response->assertJsonStructure([
            'message',
            'errors' => [],
        ]);
    }

    public function test_admin_attribute_groups_store_expect_http_forbidden_and_returns_error(): void
    {
        $response = $this->actingAs($this->user)->postJson(route('v1.admin.attribute_groups.store', [
            'name' => 'Тестовая группа атрибутов',
        ]));
        $response->assertForbidden();
        $response->assertJsonStructure([
            'error'
        ]);
    }

    public function test_admin_attribute_groups_store_expect_http_unauthorized_and_returns_error(): void
    {
        $response = $this->postJson(route('v1.admin.attribute_groups.store', [
            'name' => 'Тестовая группа атрибутов',
        ]));
        $response->assertUnauthorized();
        $response->assertJsonStructure([
            'error'
        ]);
    }
}

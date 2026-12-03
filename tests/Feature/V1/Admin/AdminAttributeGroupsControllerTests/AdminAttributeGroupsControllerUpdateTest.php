<?php

namespace Tests\Feature\V1\Admin\AdminAttributeGroupsControllerTests;

use Tests\TestCase;
use App\Models\Users;
use App\Models\AttributeGroups;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AdminAttributeGroupsControllerUpdateTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_attribute_groups_update_expect_http_accepted_and_returns_correct_structure(): void
    {
        $response = $this->actingAs($this->admin)->putJson(route('v1.admin.attribute_groups.update', 1), [
            'name' => 'Тестовая группа атрибутов',
        ]);
        $response->assertAccepted();
        $response->assertJsonStructure([
            'message',
            'data' => [
                'id',
                'name'
            ],
        ]);
    }

    public function test_admin_attribute_groups_update_expect_http_not_found_and_returns_error(): void
    {
        AttributeGroups::truncate();
        $response = $this->actingAs($this->admin)->putJson(route('v1.admin.attribute_groups.update', 0), [
            'name' => 'Тестовая группа атрибутов',
        ]);
        $response->assertNotFound();
        $response->assertJsonStructure([
            'error'
        ]);
    }

    public function test_admin_attribute_groups_update_expect_http_forbidden_and_returns_error(): void
    {
        $response = $this->actingAs($this->user)->putJson(route('v1.admin.attribute_groups.update', 1), [
            'name' => 'Тестовая группа атрибутов',
        ]);
        $response->assertForbidden();
        $response->assertJsonStructure([
            'error'
        ]);
    }

    public function test_admin_attribute_groups_update_expect_http_unauthorized_and_returns_error(): void
    {
        $response = $this->putJson(route('v1.admin.attribute_groups.update', 1), [
            'name' => 'Тестовая группа атрибутов',
        ]);
        $response->assertUnauthorized();
        $response->assertJsonStructure([
            'error'
        ]);
    }
}

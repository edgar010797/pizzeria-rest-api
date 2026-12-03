<?php

namespace Tests\Feature\V1\Admin\AdminAttributesControllerTests;

use App\Models\Attributes;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class AdminAttributesControllerUpdateTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_attributes_update_expect_http_accepted_and_returns_correct_structure(): void
    {
        $response = $this->actingAs($this->admin)->putJson(route('v1.admin.attributes.update', 1), [
            'attribute_group_id' => 1,
            'value' => 'Тестовый атрибут',
        ]);
        $response->assertAccepted();
        $response->assertJsonStructure([
            'message',
            'data' => [
                'id',
                'attribute_group_id',
                'value'
            ],
        ]);
    }

    public function test_admin_attributes_update_expect_http_not_found_and_returns_error(): void
    {
        Attributes::truncate();
        $response = $this->actingAs($this->admin)->putJson(route('v1.admin.attributes.update', 0), [
            'attribute_group_id' => 1,
            'value' => 'Тестовый атрибут',
        ]);
        $response->assertNotFound();
        $response->assertJsonStructure([
            'error'
        ]);
    }

    public function test_admin_attributes_update_expect_http_forbidden_and_returns_error(): void
    {
        $response = $this->actingAs($this->user)->putJson(route('v1.admin.attributes.update', 1), [
            'attribute_group_id' => 1,
            'value' => 'Тестовый атрибут',
        ]);
        $response->assertForbidden();
        $response->assertJsonStructure([
            'error'
        ]);
    }

    public function test_admin_attributes_update_expect_http_unauthorized_and_returns_error(): void
    {
        $response = $this->putJson(route('v1.admin.attributes.update', 1), [
            'attribute_group_id' => 1,
            'value' => 'Тестовый атрибут',
        ]);
        $response->assertUnauthorized();
        $response->assertJsonStructure([
            'error'
        ]);
    }
}

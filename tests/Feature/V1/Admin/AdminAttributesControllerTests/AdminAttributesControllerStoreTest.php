<?php

namespace Tests\Feature\V1\Admin\AdminAttributesControllerTests;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class AdminAttributesControllerStoreTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_attributes_store_expect_http_created_and_returns_correct_structure(): void
    {
        $response = $this->actingAs($this->admin)->postJson(route('v1.admin.attributes.store', [
            'attribute_group_id' => 1,
            'value' => 'Тестовый атрибут',
        ]));
        $response->assertCreated();
        $response->assertJsonStructure([
            'message',
            'data' => [
                'id',
                'attribute_group_id',
                'value'
            ],
        ]);
    }

    public function test_admin_attributes_store_expect_http_unprocessable_and_returns_message_and_errors(): void
    {
        $response = $this->actingAs($this->admin)->postJson(route('v1.admin.attributes.store', [
            'attribute_group_id' => 1,
            'value12' => 'Тестовый атрибут',
        ]));

        $response->assertUnprocessable();
        $response->assertJsonStructure([
            'message',
            'errors' => [],
        ]);
    }

    public function test_admin_attributes_store_expect_http_forbidden_and_returns_error(): void
    {
        $response = $this->actingAs($this->user)->postJson(route('v1.admin.attributes.store', [
            'attribute_group_id' => 1,
            'value' => 'Тестовый атрибут',
        ]));
        $response->assertForbidden();
        $response->assertJsonStructure([
            'error'
        ]);
    }

    public function test_admin_attributes_store_expect_http_unauthorized_and_returns_error(): void
    {
        $response = $this->postJson(route('v1.admin.attributes.store', [
            'attribute_group_id' => 1,
            'value' => 'Тестовый атрибут',
        ]));
        $response->assertUnauthorized();
        $response->assertJsonStructure([
            'error'
        ]);
    }
}

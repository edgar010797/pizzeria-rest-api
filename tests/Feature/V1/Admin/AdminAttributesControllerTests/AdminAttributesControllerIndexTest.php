<?php

namespace Tests\Feature\V1\Admin\AdminAttributesControllerTests;

use Tests\TestCase;
use App\Models\Attributes;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AdminAttributesControllerIndexTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_attributes_index_expect_http_ok_and_returns_correct_structure(): void
    {
        $response = $this->actingAs($this->admin)->getJson(route('v1.admin.attributes.index'));
        $response->assertOk();
        $response->assertJsonStructure([
            'data' => [
                '*' => [
                    'id',
                    'attribute_group_id',
                    'value',
                ]
            ],
            'meta' => [
                'total'
            ]
        ]);
    }

    public function test_admin_attributes_index_expect_http_forbidden_and_returns_error(): void
    {
        $response = $this->actingAs($this->user)->getJson(route('v1.admin.attributes.index'));
        $response->assertForbidden();
        $response->assertJsonStructure([
            'error'
        ]);
    }
}

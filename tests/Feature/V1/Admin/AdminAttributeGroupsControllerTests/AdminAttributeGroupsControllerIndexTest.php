<?php

namespace Tests\Feature\V1\Admin\AdminAttributeGroupsControllerTests;

use Tests\TestCase;
use App\Models\Users;
use App\Models\AttributeGroups;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AdminAttributeGroupsControllerIndexTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_attribute_groups_index_expect_http_ok_and_returns_correct_structure(): void
    {
        $response = $this->actingAs($this->admin)->getJson(route('v1.admin.attribute_groups.index'));
        $response->assertOk();
        $response->assertJsonStructure([
            'data' => [
                '*' => [
                    'id',
                    'name',
                ]
            ],
            'meta' => [
                'total'
            ]
        ]);
    }

    public function test_admin_attribute_groups_index_expect_http_forbidden_and_returns_error(): void
    {
        $response = $this->actingAs($this->user)->getJson(route('v1.admin.attribute_groups.index'));
        $response->assertForbidden();
        $response->assertJsonStructure([
            'error'
        ]);
    }
}

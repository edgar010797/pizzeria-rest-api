<?php

namespace Tests\Feature\V1\Admin;

use Tests\TestCase;
use App\Models\Users;
use App\Models\Orders;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AdminAuthControllerLogoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_auth_logout_expect_http_ok_and_returns_message(): void
    {
        $response = $this->actingAs($this->admin)->getJson(route('v1.admin.auth.logout'));
        $response->assertOk();
        $response->assertJsonStructure([
            'message',
        ]);
    }

    public function test_admin_auth_logout_expect_http_forbidden_and_returns_message(): void
    {
        $response = $this->actingAs($this->user)->getJson(route('v1.admin.auth.logout'));
        $response->assertForbidden();
        $response->assertJsonStructure([
            'error',
        ]);
    }
}

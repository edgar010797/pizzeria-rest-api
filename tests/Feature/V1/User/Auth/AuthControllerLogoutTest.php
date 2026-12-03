<?php

namespace Tests\Feature\V1\User\Auth;

use Tests\TestCase;
use App\Models\Users;
use App\Models\Orders;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AuthControllerLogoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_auth_logout_expect_http_ok_and_returns_message(): void
    {


        $response = $this->actingAs($this->user)->getJson(route('v1.auth.logout'));

        $response->assertOk();
        $response->assertJsonStructure([
            'message',
        ]);
    }
}

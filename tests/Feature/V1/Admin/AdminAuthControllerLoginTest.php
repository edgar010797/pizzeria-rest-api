<?php

namespace Tests\Feature\V1\Admin;

use Tests\TestCase;
use App\Models\Users;
use Illuminate\Support\Facades\Hash;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AdminAuthControllerLoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_auth_login_expect_http_ok_and_returns_token_and_expires_in(): void
    {
        Users::factory()->create([
            'name' => 'user',
            'email' => 'edgar@gmail.com',
            'password' => Hash::make('12345'),
            'firstname' => null,
            'lastname' => null,
            'phone' => null,
            'admin_permission' => true,
        ]);

        $response = $this->postJson(route('v1.admin.auth.login'), [
            'email' => 'edgar@gmail.com',
            'password' => '12345',
        ]);

        $response->assertOk();
        $response->assertJsonStructure([
            'token',
            'expires_in'
        ]);
    }

    public function test_admin_auth_login_expect_http_unauthorized_and_returns_error(): void
    {
        Users::factory()->create([
            'name' => 'user',
            'email' => 'edgar@gmail.com',
            'password' => Hash::make('12345'),
            'firstname' => null,
            'lastname' => null,
            'phone' => null,
            'admin_permission' => true,
        ]);

        $response = $this->postJson(route('v1.admin.auth.login'), [
            'email' => 'edgar@gmail.com',
            'password' => '123456',
        ]);

        $response->assertUnauthorized();
        $response->assertJsonStructure([
            'error'
        ]);
    }

    public function test_admin_auth_login_expect_http_forbidden_and_returns_error(): void
    {
        Users::factory()->create([
            'name' => 'user',
            'email' => 'edgar@gmail.com',
            'password' => Hash::make('12345'),
            'firstname' => null,
            'lastname' => null,
            'phone' => null,
            'admin_permission' => false,
        ]);

        $response = $this->postJson(route('v1.admin.auth.login'), [
            'email' => 'edgar@gmail.com',
            'password' => '123456',
        ]);

        $response->assertForbidden();
        $response->assertJsonStructure([
            'error',
        ]);
    }
}

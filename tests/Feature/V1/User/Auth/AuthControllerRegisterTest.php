<?php

namespace Tests\Feature\V1\User\Auth;

use Tests\TestCase;
use App\Models\Users;
use Illuminate\Support\Facades\Hash;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AuthControllerRegisterTest extends TestCase
{
    use RefreshDatabase;

    public function test_auth_register_expect_http_created_and_returns_correct_structure(): void
    {
        $response = $this->postJson(route('v1.auth.register'), [
            'name' => 'test',
            'password' => '12345',
            'firstname' => 'Илон',
            'lastname' => 'Маск',
            'email' => 'edgar@gmail.com',
            'phone' => '89608089559',
        ]);

        $response->assertCreated();
        $response->assertJsonStructure([
            'token',
            'user' => [
                'id',
                'name',
                'email',
                'phone',
                'firstname',
                'lastname'
            ]
        ]);

        $this->assertDatabaseHas('users', [
            'email' => 'edgar@gmail.com',
        ]);

        $this->user = Users::where('email', 'edgar@gmail.com')->first();
        $this->assertTrue(Hash::check('12345', $this->user->password));
    }

    public function test_auth_register_expect_http_unprocessable_and_returns_message_and_errors(): void
    {
        $response = $this->postJson(route('v1.auth.register'), [
            'name' => 'user',
            'password' => '1234',
            'firstname' => 'Илон',
            'lastname' => 'Маск',
            'email' => 'edgar@gmail.com',
            'phone' => '89608089559',
        ]);

        $response->assertUnprocessable();
        $response->assertJsonStructure([
            'message',
            'errors' => [],
        ]);
    }
}

<?php

namespace Tests;

use App\Models\Users;
use Tymon\JWTAuth\Token;
use Tymon\JWTAuth\Facades\JWTAuth;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected $seed = true;

    protected $admin, $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = Users::where('admin_permission', true)->first();
        $this->user = Users::where('admin_permission', false)->first();
    }

    public function actingAs($user, $driver = null)
    {
        $token = JWTAuth::fromUser($user);
        $this->withHeader('Authorization', "Bearer {$token}");
        parent::actingAs($user);

        return $this;
    }
}

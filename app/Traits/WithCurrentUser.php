<?php

namespace App\Traits;

use App\Services\Interfaces\AuthServiceInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;


trait WithCurrentUser
{
    private function authService(): AuthServiceInterface
    {
        return App::make(AuthServiceInterface::class);
    }

    public function currentUser(): mixed
    {
        return $this->authService()->getUser();
    }

    public function updateUser(Request $request): mixed
    {
        return $this->authService()->updateUser($request);
    }
}

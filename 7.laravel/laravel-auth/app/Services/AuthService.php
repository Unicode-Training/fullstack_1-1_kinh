<?php

namespace App\Services;

use Illuminate\Support\Facades\Auth;

class AuthService
{
    public function login(string $email, string $password)
    {
        return Auth::attempt(['email' => $email, 'password' => $password]);
    }
}

//Auth
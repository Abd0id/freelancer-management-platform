<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

// use function Pest\Laravel\session;

class LoginService
{

    public function login($credentials)
    {
        if (Auth::attempt($credentials)) {

            session()->regenerate();
            return true;        
        }

        return false;
    }
}
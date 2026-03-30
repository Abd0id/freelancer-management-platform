<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

// use function Pest\Laravel\session;

class RegisterService
{

    public function register($data)
    {

        $newUser = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => $data['role'],
        ]);

        // to login the new user automatically, without needing the user to login after the sign up
        if ($newUser) {
            Auth::login($newUser);
        }
        
    }

}
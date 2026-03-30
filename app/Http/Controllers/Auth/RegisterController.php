<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\RegisterService;
use Illuminate\Http\Request;

class RegisterController extends Controller
{

    public function signup()
    {
        return view('register');
    }

    public function register(Request $request)
    {

        $validData = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|string|email|unique:users',
            'password' => 'required|string|min:8|max:50|confirmed',
            'role' => 'required'
        ]);

        try {

            $service = new RegisterService();
            $service->register($validData);

            return redirect('/');
        } catch (\Exception) {
            return back()->with('error', 'Something went wrong.');
        }
    }

}
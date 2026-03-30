<?php
namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Services\LoginService;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{

    public function showLoginForm()
    {
        return view('login');
    }
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string|max:255'
        ]);


        $service = new LoginService();

        if (!$service->login($credentials)) {
            return back()->withErrors(['email' => 'Invalide email or password'])->withInput();
        }

        $user = Auth::user();

        if ($user->role === 'admin') {
            return redirect('/admin');
        } else {
            return redirect('/');
        }
    }

    
    public function logout(Request $request)
    {
        auth()->logout();
        return redirect('/login');
    }
}
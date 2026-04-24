<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    public function index() {
        $users = User::whereNot('role','admin')->get();
        return view('users.index', compact('users'));
    }
    public function create() {
        return view('users.create');
    }
    public function edit() {
        $users = User::whereNot('role','admin')->get();
        return view('users.index', compact('users'));
    }

    public function store(Request $request) {
        $data = $request->all();
        $data['password'] = bcrypt($data['password']);

        return User::create($data);
    }

    public function update(Request $request, $id) {
        $user = User::findOrFail($id);
        $user->update($request->all());

        return $user;
    }

    public function destroy($id) {
        return User::destroy($id);
    }
}

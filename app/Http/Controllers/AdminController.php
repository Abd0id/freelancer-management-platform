<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $users = User::all();
        $projects = Project::where('status', 'in_progress')->get();
        $payments = Payment::all();
        return view('admin.dashboard', compact('users', 'projects', 'payments'));
    }
}

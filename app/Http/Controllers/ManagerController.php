<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ManagerController extends Controller
{
    public function index()
    {
        $projects = Project::where('manager_id', Auth::user()->id)->get();
        $freelancers = User::where('role', 'freelancer')->get();
        return view('manager.index', compact('freelancers', 'projects'));
    }
}

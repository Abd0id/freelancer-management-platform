<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class FreelancerController extends Controller
{
    public function index()
    {
        $freelancers = User::where('role','freelancer')->get();
        return view('freelancer.index',compact('freelancers'));
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class FreelancerController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        $projects = $user->projects()->with('manager')->latest()->get();
        $activeProjectsCount = $projects->where('status', 'in_progress')->count();
        $pendingDeliverablesCount = $user->deliverables()->where('status', 'pending')->count();
        $totalEarned = $user->payments()->where('status', 'completed')->sum('amount');
        $recentPayments = $user->payments()->with('project')->latest()->take(5)->get();

        return view('freelancer.index', compact(
            'projects',
            'activeProjectsCount',
            'pendingDeliverablesCount',
            'totalEarned',
            'recentPayments'
        ));
    }
}

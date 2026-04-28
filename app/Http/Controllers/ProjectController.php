<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::with('manager', 'freelancers')->get();
        return view('projects.index', compact('projects'));
    }
    
    public function create()
    {
        return view('projects.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|max:255',
            'description' => 'required',
            'start_date' => 'required',
            'end_date' => 'required',
        ]);


        Project::create([
            'name' => $request->name,
            'description' => $request->description,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'manager_id' => Auth::id(),
        ]);

        return redirect()->back()->with('success', 'Data saved successfully!');

    }

    public function show($id)
    {
        return Project::with('freelancers', 'deliverables')->findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $project = Project::findOrFail($id);
        $project->update($request->all());
        return $project;
    }

    public function destroy($id)
    {
        return Project::destroy($id);
    }

    public function assignFreelancer(Request $request, $id)
    {
        $project = Project::findOrFail($id);

        $freelancer = User::where('id', $request->user_id)
            ->where('role', 'freelancer')
            ->where('is_active', true)
            ->firstOrFail();

        $project->freelancers()->attach($freelancer->id);

        return response()->json(['message' => 'Assigned']);
    }
}
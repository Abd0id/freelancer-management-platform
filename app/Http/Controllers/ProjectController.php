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
    public function mine()
    {
        // $projects = Project::where('manager_id', Auth::user()->id)->with('freelancers')->get();
        $freelancer = Auth::user(); 

        $projects = $freelancer->projects;
        return view('projects.my_projects', compact('projects'));
    }
    public function show($id)
    {
        $project = Project::find($id);
        return view('projects.show', compact('project'));
    }

    public function create()
    {
        return view('projects.create');
    }
    public function edit($id)
    {
        $project = Project::find($id);

        return view('projects.edit', compact('project'));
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

    public function update(Request $request, $id)
    {
        $project = Project::findOrFail($id);
        $project->update($request->all());
        return redirect()->back()->with('success', 'Data updated successfully!');
    }

    public function destroy($id)
    {
        Project::destroy($id);
        return redirect()->back()->with('success', 'Data deleted successfully!');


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
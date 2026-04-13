<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;

class ProjectController extends Controller
{
    public function index() {
        $projects = Project::with('manager', 'freelancers')->get();
        return view('projects.index',compact('projects'));
    }

    public function store(Request $request) {
        return Project::create($request->all());
    }

    public function show($id) {
        return Project::with('freelancers', 'deliverables')->findOrFail($id);
    }

    public function update(Request $request, $id) {
        $project = Project::findOrFail($id);
        $project->update($request->all());
        return $project;
    }

    public function destroy($id) {
        return Project::destroy($id);
    }

    public function assignFreelancer(Request $request, $id) {
        $project = Project::findOrFail($id);

        $freelancer = User::where('id', $request->user_id)
            ->where('role', 'freelancer')
            ->where('is_active', true)
            ->firstOrFail();

        $project->freelancers()->attach($freelancer->id);

        return response()->json(['message' => 'Assigned']);
    }
}
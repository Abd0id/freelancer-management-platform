<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use App\Models\Deliverable;

class DeliverableController extends Controller
{
    public function index($id)
    {
        $deliverables = Deliverable::where('project_id', $id)->get();
        return view('delivrebales.index', compact('deliverables', 'id'));
    }
    public function create($id)
    {
        $project = Project::find($id);
        return view('delivrebales.create', compact('project'));
    }
    public function store(Request $request, $id)
    {
        $request->validate([
            'file' => 'required|file|max:2048|mimes:pdf'
        ]);
        $path = $request->file('file')->store('uploads', 'public');

        Deliverable::create([
            'project_id' => $id,
            'freelancer_id' => $request->freelancer_id,
            'file_path' => $path,
        ]);

        return redirect()->back()->with('success', 'Data saved successfully!');
    }

    public function updateStatus(Request $request, $id)
    {
        $d = Deliverable::findOrFail($id);
        $d->status = $request->status;
        $d->save();

        return $d;
    }
}

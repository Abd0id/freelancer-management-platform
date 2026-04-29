<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use App\Models\Deliverable;

class DeliverableController extends Controller
{
    public function index(){
        $deliverables = Deliverable::all();
        return view('delivrebales.index',compact('deliverables'));
    }
    public function create(){
        $deliverables = Deliverable::all();
        $project = Project::find(3);
        return view('delivrebales.create',compact('deliverables','project'));
    }
    public function store(Request $request) {
        return Deliverable::create($request->all());
    }

    public function updateStatus(Request $request, $id) {
        $d = Deliverable::findOrFail($id);
        $d->status = $request->status;
        $d->save();

        return $d;
    }
}

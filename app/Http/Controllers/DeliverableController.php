<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Deliverable;

class DeliverableController extends Controller
{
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

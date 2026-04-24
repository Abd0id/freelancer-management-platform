<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payment;

class PaymentController extends Controller
{

    public function index()
    {
        $payments = Payment::all();
        return view('payment.index',compact('payments'));
    }

    public function store(Request $request)
    {
        return Payment::create($request->all());
    }

    public function validatePayment($id)
    {
        $payment = Payment::findOrFail($id);

        if ($payment->project->status !== 'completed') {
            return response()->json(['error' => 'Project not completed'], 400);
        }

        $payment->status = 'validated';
        $payment->save();

        return $payment;
    }
}

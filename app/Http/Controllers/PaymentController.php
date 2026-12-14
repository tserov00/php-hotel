<?php

namespace App\Http\Controllers;

use App\Models\Payment;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::orderByDesc('id')->paginate(10);

        return view('payments.index', ['payments' => $payments]);
    }

    public function show(string $id)
    {
        return view('payments.show', ['payment' => Payment::findOrFail($id)]);
    }
}

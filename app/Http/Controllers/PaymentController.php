<?php

namespace App\Http\Controllers;

use App\Enums\PaymentStatus;
use App\Models\Payment;
use App\Services\ArchiveService;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $query = Payment::orderByDesc('id');
        $archive = $request->boolean('archive');
        $totalAmount = null;

        if ($archive) {
            $query->onlyTrashed();
        } else {
            $totalAmount = Payment::where('status', PaymentStatus::confirm)->sum('amount');
        }

        return view('payments.index', [
            'payments' => $query->paginate(10)->withQueryString(),
            'archive' => $archive,
            'totalAmount' => $totalAmount,
        ]);
    }

    public function destroy(string $id, ArchiveService $archiveService)
    {
        Payment::findOrFail($id);
        $archiveService->archivePayment((int) $id);

        return redirect()->route('payments.index')
            ->with('status', 'Запись отправлена в архив.');
    }

    public function show(string $id)
    {
        return view('payments.show', ['payment' => Payment::withTrashed()->findOrFail($id)]);
    }
}

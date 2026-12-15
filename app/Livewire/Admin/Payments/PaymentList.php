<?php

namespace App\Livewire\Admin\Payments;

use App\Enums\PaymentStatus;
use App\Models\Payment;
use App\Services\ArchiveService;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
class PaymentList extends Component
{
    use WithPagination;

    #[Url]
    public bool $archive = false;

    public function archiveRecord(int $id, ArchiveService $archives)
    {
        $archives->archivePayment($id);

        return redirect()->route('payments.index')->with('status', 'Запись отправлена в архив.');
    }

    public function render()
    {
        $query = Payment::orderByDesc('id');
        $archive = $this->archive;
        $totalAmount = null;

        if ($archive) {
            $query->onlyTrashed();
        } else {
            $totalAmount = Payment::where('status', PaymentStatus::confirm)->sum('amount');
        }

        return view('livewire.admin.payments.index', [
            'payments' => $query->paginate(10),
            'archive' => $archive,
            'totalAmount' => $totalAmount,
        ]);
    }
}

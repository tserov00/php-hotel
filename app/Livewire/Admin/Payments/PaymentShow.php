<?php

namespace App\Livewire\Admin\Payments;

use App\Models\Payment;
use App\Services\ArchiveService;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;

#[Layout('layouts.app')]
class PaymentShow extends Component
{
    #[Locked]
    public int $id;

    public function archiveRecord(int $id, ArchiveService $archives)
    {
        $archives->archivePayment($id);

        return redirect()->route('payments.index')->with('status', 'Запись отправлена в архив.');
    }

    public function render()
    {
        return view('livewire.admin.payments.show', ['payment' => Payment::withTrashed()->findOrFail($this->id)]);
    }
}

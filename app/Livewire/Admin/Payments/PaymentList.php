<?php

namespace App\Livewire\Admin\Payments;

use App\Models\Payment;
use App\Services\ArchiveService;
use App\Services\PaymentService;
use Carbon\CarbonImmutable;
use Illuminate\Contracts\View\View;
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

    #[Url(except: '')]
    public string $month = '';

    public function updatedMonth(): void
    {
        $this->resetPage();
    }

    public function archiveRecord(int $id, ArchiveService $archives)
    {
        $archives->archivePayment($id);

        return redirect()->route('payments.index')->with('status', 'Запись отправлена в архив.');
    }

    public function render(PaymentService $payments): View
    {
        $query = Payment::query();
        $archive = $this->archive;
        $months = [];

        if ($archive) {
            $query->onlyTrashed();
        } else {
            $months = $payments->monthOptions();

            if (isset($months[$this->month])) {
                $start = CarbonImmutable::createFromFormat('!Y-m', $this->month);
                $query->where('created_at', '>=', $start)
                    ->where('created_at', '<', $start->addMonth());
            }
        }

        return view('livewire.admin.payments.index', [
            'payments' => $query->orderByDesc('id')->paginate(10),
            'archive' => $archive,
            'months' => $months,
        ]);
    }
}

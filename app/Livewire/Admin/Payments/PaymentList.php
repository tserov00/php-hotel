<?php

namespace App\Livewire\Admin\Payments;

use App\Enums\PaymentStatus;
use App\Models\Payment;
use App\Services\ArchiveService;
use Carbon\CarbonImmutable;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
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

    public function render(): View
    {
        $query = Payment::query();
        $archive = $this->archive;
        $totalAmount = null;
        $monthlyAmount = null;
        $months = [];

        if ($archive) {
            $query->onlyTrashed();
        } else {
            $months = $this->monthOptions();
            $totalAmount = (clone $query)->where('status', PaymentStatus::confirm)->sum('amount');

            if (isset($months[$this->month])) {
                $start = CarbonImmutable::createFromFormat('!Y-m', $this->month);
                $query->where('created_at', '>=', $start)
                    ->where('created_at', '<', $start->addMonth());

                $monthlyAmount = (clone $query)->where('status', PaymentStatus::confirm)->sum('amount');
            }
        }

        return view('livewire.admin.payments.index', [
            'payments' => $query->orderByDesc('id')->paginate(10),
            'archive' => $archive,
            'totalAmount' => $totalAmount,
            'monthlyAmount' => $monthlyAmount,
            'months' => $months,
        ]);
    }

    /** @return array<string, string> */
    private function monthOptions(): array
    {
        $range = Payment::selectRaw('MIN(created_at) as first_payment, MAX(created_at) as last_payment')->first();
        $current = CarbonImmutable::now()->startOfMonth();
        $first = $current->min($range->first_payment)->startOfYear();
        $last = $current->max($range->last_payment)->startOfMonth();
        $months = [];

        for ($date = $last; $date >= $first; $date = $date->subMonth()) {
            $months[$date->format('Y-m')] = Str::ucfirst($date->locale('ru')->isoFormat('MMMM YYYY'));
        }

        return $months;
    }
}

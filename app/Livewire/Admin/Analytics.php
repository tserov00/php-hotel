<?php

namespace App\Livewire\Admin;

use App\Services\AnalyticsService;
use App\Services\PaymentService;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Analytics extends Component
{
    public string $month = '';

    public function render(AnalyticsService $analyticsService, PaymentService $payments)
    {
        $selectedMonth = $payments->parsePaymentMonth($this->month);
        $report = $analyticsService->getReport($selectedMonth);
        $report['selectedMonth'] = $selectedMonth;

        return view('livewire.admin.analytics', $report);
    }
}

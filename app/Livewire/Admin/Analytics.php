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
        $months = $payments->monthOptions();
        $selectedMonth = isset($months[$this->month]) ? $this->month : null;
        $report = $analyticsService->getReport($selectedMonth);
        $report['months'] = $months;

        return view('livewire.admin.analytics', $report);
    }
}

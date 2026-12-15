<?php

namespace App\Livewire;

use App\Models\BookedService;
use App\Models\Service;
use App\Services\ServiceOrderService;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;

#[Layout('layouts.app')]
class MealPlanChange extends Component
{
    #[Locked]
    public int $orderId;

    public $serviceId;

    public function mount(BookedService $bookedService): void
    {
        $this->orderId = $bookedService->id;
    }

    private function order(): BookedService
    {
        $order = BookedService::findOrFail($this->orderId);
        $booking = $order->booking()->firstOrFail();
        abort_unless($booking->user_id == auth()->id() || auth()->user()->hasRole('admin'), 403);
        abort_unless($order->service->isMealPlan(), 404);

        return $order;
    }

    public function checkout(ServiceOrderService $orders)
    {
        $this->validate(['serviceId' => ['required', 'integer', 'exists:services,id']]);
        $order = $this->order();
        $orders->validateMealPlanChange($order, Service::findOrFail($this->serviceId));

        return redirect()->route('checkout.mealPlan.show', [
            'bookedService' => $order->id,
            'service_id' => $this->serviceId,
        ]);
    }

    public function render(ServiceOrderService $serviceOrderService)
    {
        $bookedService = $this->order();
        $booking = $bookedService->booking;
        $mealPlans = Service::whereIn('code', Service::MEAL_PLAN_CODES)
            ->where('id', '!=', $bookedService->service_id)
            ->orderBy('id')
            ->get();
        $serviceQuantities = [];

        foreach ($mealPlans as $mealPlan) {
            $serviceQuantities[$mealPlan->id] = $serviceOrderService->calculateQuantity($booking, $mealPlan, []);
        }

        return view('livewire.meal-plan-change', [
            'booking' => $booking,
            'bookedService' => $bookedService,
            'mealPlans' => $mealPlans,
            'serviceQuantities' => $serviceQuantities,
        ]);
    }
}

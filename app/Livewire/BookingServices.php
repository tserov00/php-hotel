<?php

namespace App\Livewire;

use App\Enums\BookedServiceStatus;
use App\Models\Booking;
use App\Models\Service;
use App\Services\ServiceOrderService;
use Carbon\Carbon;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;

#[Layout('layouts.app')]
class BookingServices extends Component
{
    #[Locked]
    public int $bookingId;

    public array $quantities = [];

    public function mount(Booking $booking): void
    {
        abort_unless($booking->user_id == auth()->id(), 403);
        $this->bookingId = $booking->id;
        $this->quantities = Service::all()->mapWithKeys(fn ($service) => [$service->id => 1])->all();
    }

    private function booking(): Booking
    {
        return Booking::where('user_id', auth()->id())->findOrFail($this->bookingId);
    }

    public function checkout(int $id, ServiceOrderService $orders)
    {
        $booking = $this->booking();
        $service = Service::findOrFail($id);
        $orders->validateServiceOrder($booking, $service);
        $this->validate(["quantities.$id" => ['required', 'integer', 'min:1', 'max:4294967295']]);

        return redirect()->route('checkout.service.show', [
            'booking' => $booking->id,
            'service_id' => $id,
            'quantity' => $this->quantities[$id],
        ]);
    }

    public function cancelService(int $id, ServiceOrderService $orders): void
    {
        $order = $this->booking()->bookedServices()->findOrFail($id);
        $orders->cancelBookedService($order);
        session()->flash('status', 'Заказ услуги отменён. Платёж возвращён.');
    }

    public function render(ServiceOrderService $serviceOrderService)
    {
        $booking = $this->booking();
        $booking->load(['room.roomType', 'bookedServices.service', 'bookedServices.payment']);
        $services = Service::orderByRaw("CASE code
            WHEN 'breakfast' THEN 1
            WHEN 'breakfast_dinner' THEN 2
            WHEN 'meals' THEN 3
            ELSE 4
        END")
            ->orderBy('name')
            ->get();
        $nights = (int) Carbon::parse($booking->check_in)->diffInDays(Carbon::parse($booking->check_out));
        $serviceQuantities = [];
        $hasMealPlan = false;

        foreach ($services as $service) {
            $serviceQuantities[$service->id] = $service->isMealPlan()
                ? $serviceOrderService->calculateQuantity($booking, $service, [])
                : (int) ($this->quantities[$service->id] ?? 0);
        }

        foreach ($booking->bookedServices as $bookedService) {
            if ($bookedService->status == BookedServiceStatus::confirmed && $bookedService->service->isMealPlan()) {
                $hasMealPlan = true;
                break;
            }
        }

        return view('livewire.booking-services', [
            'booking' => $booking,
            'services' => $services,
            'nights' => $nights,
            'serviceQuantities' => $serviceQuantities,
            'hasMealPlan' => $hasMealPlan,
        ]);
    }
}

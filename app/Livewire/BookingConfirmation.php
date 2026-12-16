<?php

namespace App\Livewire;

use App\Models\Booking;
use App\Models\RoomType;
use App\Models\Service;
use App\Services\BookingService;
use App\Services\CheckoutService;
use App\Services\ServiceOrderService;
use Carbon\Carbon;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Locked;
use Livewire\Attributes\On;
use Livewire\Component;

class BookingConfirmation extends Component
{
    #[Locked]
    public array $stay;

    #[Locked]
    public ?int $roomTypeId = null;

    public $mealPlan = '';
    public array $selected = [];
    public array $quantities = [];
    public $comment = '';

    public function mount(array $search, ?int $roomTypeId): void
    {
        $this->stay = [
            'check_in' => $search['check_in'],
            'check_out' => $search['check_out'],
            'guests_count' => (int) $search['guests'],
        ];
        $this->roomTypeId = $roomTypeId;

        $selections = collect($search['services'] ?? [])->keyBy('id');
        foreach (Service::all() as $service) {
            $item = $selections->get($service->id);
            if ($service->isMealPlan()) {
                if ($item) {
                    $this->mealPlan = $service->id;
                }
            } else {
                $this->selected[$service->id] = (bool) $item;
                $this->quantities[$service->id] = $item['quantity'] ?? 1;
            }
        }
    }

    #[On('choose-room')]
    public function open(int $id): void
    {
        abort_unless(auth()->check(), 403);
        $this->roomTypeId = RoomType::findOrFail($id)->id;
        $this->resetErrorBag();
        $this->dispatch('show-confirmation');
    }

    public function updated(): void
    {
        $this->resetErrorBag();
    }

    private function selections(): array
    {
        $services = [];
        if ($this->mealPlan) {
            $services[] = ['id' => $this->mealPlan];
        }

        foreach ($this->selected as $id => $selected) {
            if ($selected) {
                $services[] = ['id' => $id, 'quantity' => $this->quantities[$id] ?? null];
            }
        }

        return $services;
    }

    public function reserve(CheckoutService $checkoutService, BookingService $bookingService)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $this->validate(['comment' => ['nullable', 'string', 'max:5000']]);
        if ($this->stay['check_in'] < today()->toDateString()) {
            return redirect()->route('search.index')->with('error', 'Выберите новые даты.');
        }

        $roomType = RoomType::findOrFail($this->roomTypeId);
        $bookingData = $this->stay;
        $bookingData['room_type_id'] = $roomType->id;
        $bookingData['services'] = $this->selections();
        $bookingData['comment'] = $this->comment;
        $checkoutService->prepareBookingOrder($roomType, $bookingData);

        $roomHold = $bookingService->holdRoom(
            auth()->user(),
            $roomType,
            $bookingData['check_in'],
            $bookingData['check_out'],
        );
        $bookingData['hold_id'] = $roomHold->id;
        $bookingData['order_key'] = hash('sha256', json_encode($bookingData));
        session()->put('booking_checkout', $bookingData);

        return redirect()->route('checkout.show', ['hold_id' => $roomHold->id]);
    }

    public function render(CheckoutService $checkoutService, ServiceOrderService $serviceOrderService)
    {
        $checkIn = Carbon::parse($this->stay['check_in']);
        $checkOut = Carbon::parse($this->stay['check_out']);
        $roomType = RoomType::find($this->roomTypeId);
        $services = Service::orderBy('id')->get();
        $booking = new Booking($this->stay);
        $serviceQuantities = [];
        foreach ($services as $service) {
            if ($service->isMealPlan()) {
                $serviceQuantities[$service->id] = $serviceOrderService->calculateQuantity($booking, $service, []);
            }
        }

        $total = null;
        if ($roomType) {
            try {
                $bookingCost = $checkoutService->prepareBookingOrder($roomType, $this->stay + ['services' => $this->selections()]);
                $total = (string) $bookingCost['total'];
            } catch (ValidationException $error) {
                $this->addError('services', $error->getMessage());
            }
        }

        return view('livewire.booking-confirmation', [
            'roomType' => $roomType,
            'checkIn' => $checkIn,
            'checkOut' => $checkOut,
            'guests' => $this->stay['guests_count'],
            'nights' => (int) $checkIn->diffInDays($checkOut),
            'services' => $services,
            'serviceQuantities' => $serviceQuantities,
            'total' => $total,
        ]);
    }
}

<?php

namespace App\Livewire;

use App\Models\Booking;
use App\Services\BookingService;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class MyBookings extends Component
{
    public function cancelBooking(int $id, BookingService $bookings): void
    {
        $booking = Booking::where('user_id', auth()->id())->findOrFail($id);
        $bookings->cancelBooking($booking);
        session()->flash('status', 'Бронирование и активные услуги отменены. Платежи возвращены.');
    }

    public function render()
    {
        $bookings = Booking::with(['room.roomType', 'payment'])
            ->withCount('bookedServices')
            ->where('user_id', auth()->id())
            ->orderByDesc('check_in')
            ->get();

        return view('livewire.my-bookings', ['bookings' => $bookings]);
    }
}

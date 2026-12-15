<?php

namespace App\Livewire\Admin\Bookings;

use App\Enums\BookingStatus;
use App\Models\BookedService;
use App\Models\Booking;
use App\Services\ArchiveService;
use App\Services\BookingService;
use App\Services\ServiceOrderService;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;

#[Layout('layouts.app')]
class BookingShow extends Component
{
    #[Locked]
    public int $id;

    public function archiveRecord(int $id, ArchiveService $archives)
    {
        $archives->archiveBooking($id);

        return redirect()->route('bookings.index')->with('status', 'Запись отправлена в архив.');
    }

    public function cancelBooking(int $id, BookingService $bookings)
    {
        $bookings->cancelBooking(Booking::findOrFail($id));

        return redirect()->route('bookings.index')
            ->with('status', 'Бронирование и активные услуги отменены. Платежи возвращены.');
    }

    public function cancelService(int $id, ServiceOrderService $orders): void
    {
        $service = BookedService::where('booking_id', $this->id)->findOrFail($id);
        $orders->cancelBookedService($service);
        session()->flash('status', 'Заказ услуги отменён. Платёж возвращён.');
    }

    public function archiveService(int $id, ArchiveService $archives): void
    {
        BookedService::where('booking_id', $this->id)->findOrFail($id);
        $archives->archiveBookedService($id);
        session()->flash('status', 'Заказ услуги отправлен в архив.');
    }

    public function render()
    {
        $booking = Booking::withTrashed()->with([
            'user' => fn ($query) => $query->withTrashed(),
            'room' => fn ($query) => $query->withTrashed(),
            'room.roomType' => fn ($query) => $query->withTrashed(),
            'payment' => fn ($query) => $query->withTrashed(),
            'bookedServices' => fn ($query) => $query->withTrashed(),
            'bookedServices.service',
            'bookedServices.payment' => fn ($query) => $query->withTrashed(),
        ])->findOrFail($this->id);

        return view('livewire.admin.bookings.show', ['booking' => $booking]);
    }
}

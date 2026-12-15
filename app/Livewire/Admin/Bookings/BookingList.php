<?php

namespace App\Livewire\Admin\Bookings;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Services\ArchiveService;
use App\Services\BookingService;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
class BookingList extends Component
{
    use WithPagination;

    #[Url]
    public bool $archive = false;

    #[Url(as: 'today')]
    public bool $todayOnly = false;

    public function updatedTodayOnly(): void
    {
        $this->resetPage();
    }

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

    public function render()
    {
        $query = Booking::with(['user', 'room.roomType', 'payment'])->orderByDesc('check_in')->orderByDesc('id');
        $archive = $this->archive;
        $todayOnly = !$archive && $this->todayOnly;

        if ($archive) {
            $query->onlyTrashed()->with([
                'user' => fn ($query) => $query->withTrashed(),
                'room' => fn ($query) => $query->withTrashed(),
                'room.roomType' => fn ($query) => $query->withTrashed(),
                'payment' => fn ($query) => $query->withTrashed(),
            ]);
        }

        if ($todayOnly) {
            $date = today();
            $query->where('status', BookingStatus::confirmed)
                ->whereDate('check_in', '<=', $date)
                ->whereDate('check_out', '>=', $date);
        }

        return view('livewire.admin.bookings.index', [
            'bookings' => $query->paginate(10),
            'archive' => $archive,
            'todayOnly' => $todayOnly,
        ]);
    }
}

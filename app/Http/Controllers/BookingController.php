<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Services\BookingService;
use Illuminate\Http\Request;
use Symfony\Component\Finder\Exception\AccessDeniedException;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::with(['user', 'room.roomType', 'payment'])
            ->orderByDesc('check_in')
            ->paginate(10);

        return view('bookings.index', ['bookings' => $bookings]);
    }

    public function indexForUser(Request $request)
    {
        $bookings = Booking::with(['room.roomType', 'payment'])
            ->withCount('bookedServices')
            ->where('user_id', $request->user()->id)
            ->orderByDesc('check_in')
            ->get();

        return view('bookings.indexForUser', ['bookings' => $bookings]);
    }

    public function prepare(Request $request)
    {
        $validated = $request->validate([
            'room_type_id' => ['required', 'integer', 'exists:room_types,id'],
            'check_in' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'check_out' => ['required', 'date_format:Y-m-d', 'after:check_in'],
            'guests_count' => ['required', 'integer', 'min:1'],
        ]);

        return redirect()->route('search.results', [
            'check_in' => $validated['check_in'],
            'check_out' => $validated['check_out'],
            'guests' => $validated['guests_count'],
            'booking' => $validated['room_type_id'],
        ]);
    }

    public function show(string $id)
    {
        $booking = Booking::with(['user', 'room.roomType', 'payment', 'bookedServices.service', 'bookedServices.payment'])->findOrFail($id);

        return view('bookings.show', ['booking' => $booking]);
    }

    public function cancelBooking(Request $request, BookingService $bookingService)
    {
        $request->validate([
            'bookingId' => ['required', 'integer', 'min:1'],
        ]);

        $booking = Booking::findOrFail($request->input('bookingId'));
        $user = $request->user();

        if ($booking->user_id != $user->id && !$user->hasRole('admin')) {
            throw new AccessDeniedException();
        }

        $bookingService->cancelBooking($booking);

        if ($user->hasRole('admin')) {
            return redirect()->route('bookings.index')
                ->with('status', 'Бронирование и активные услуги отменены. Платежи возвращены.');
        }

        return redirect()
            ->route('bookings.mine')
            ->with('status', 'Бронирование и активные услуги отменены. Платежи возвращены.');
    }
}

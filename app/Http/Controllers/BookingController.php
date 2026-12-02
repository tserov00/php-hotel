<?php

namespace App\Http\Controllers;

use App\Enums\PaymentMethod;
use App\Enums\UserRole;
use App\Models\Booking;
use App\Models\RoomType;
use App\Services\BookingService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Symfony\Component\Finder\Exception\AccessDeniedException;

class BookingController extends Controller
{
    public function index()
    {
        return view('bookings.index', ['bookings' => Booking::with('payment')->get()]);
    }

    public function indexForUser(Request $request)
    {
        $bookings = Booking::with(['room.roomType', 'payment'])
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

    public function store(Request $request, BookingService $bookingService)
    {
        $validated = $request->validate([
            'room_type_id' => ['required', 'integer', 'exists:room_types,id'],
            'check_in' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'check_out' => ['required', 'date_format:Y-m-d', 'after:check_in'],
            'payment_method' => ['required', Rule::enum(PaymentMethod::class)],
            'guests_count' => ['required', 'integer', 'min:1'],
            'comment' => ['nullable', 'string', 'max:5000'],
        ]);

        $bookingService->createBooking(
            user: $request->user(),
            roomType: RoomType::findOrFail((int) $validated['room_type_id']),
            check_in: $validated['check_in'],
            check_out: $validated['check_out'],
            paymentMethod: PaymentMethod::from($validated['payment_method']),
            guestsCount: (int) $validated['guests_count'],
            comment: $validated['comment'] ?? '',
        );

        return redirect()
            ->route('bookings.mine')
            ->with('status', 'Бронирование создано.');
    }

    public function show(string $id)
    {
        $booking = Booking::with('payment')->findOrFail($id);

        return view('bookings.show', ['booking' => $booking, ]);
    }

    public function edit(string $id)
    {
        $booking = Booking::findOrFail($id);

        return view('bookings.edit', [
            'booking' => $booking,
        ]);
    }

    public function update(Request $request, string $id)
    {
        $booking = Booking::findOrFail($id);
        $booking->update($request->only(['check_in', 'check_out', 'guests_count', 'comment', 'room_id']));

        return response()->json($booking, 200);
    }

    public function destroy(string $id)
    {
        $booking = Booking::findOrFail($id);
        $booking->delete();

        return response()->json($booking, 200);
    }

    public function cancelBooking(Request $request, BookingService $bookingService)
    {
        $booking = Booking::findOrFail($request->input('bookingId'));
        $user = $request->user();
        if ($booking->user_id != $user->id && $user->role != UserRole::Admin) {
            throw new AccessDeniedException();
        }
        $bookingService->cancelBooking($booking);

        return redirect()
            ->route('bookings.mine')
            ->with('status', 'Бронирование отменено.');
    }
}

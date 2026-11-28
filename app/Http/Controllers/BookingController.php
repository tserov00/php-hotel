<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use App\Models\RoomType;
use App\Services\BookingService;
use App\Enums\PaymentMethod;
use Illuminate\Contracts\View\View;
use Illuminate\Validation\Rule;
use App\Enums\UserRole;
use Symfony\Component\Finder\Exception\AccessDeniedException;

class BookingController extends Controller
{
    public function index()
    {
        return view('bookings.index', ['bookings' => Booking::all(), ]);
    }

    public function indexForUser(Request $request): View
    {
        $bookings = Booking::with('room.roomType')
            ->where('user_id', $request->user()->id)
            ->orderByDesc('check_in')
            ->get();

        return view('bookings.indexForUser', ['bookings' => $bookings]);
    }

    public function create(Request $request): View
    {
        $validated = $request->validate([
            'room_type_id' => ['required', 'integer', 'exists:room_types,id'],
            'check_in' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'check_out' => ['required', 'date_format:Y-m-d', 'after:check_in'],
            'guests_count' => ['required', 'integer', 'min:1'],
        ]);

        return view('bookings.create', [
            'roomType' => RoomType::findOrFail($validated['room_type_id']),
            'checkIn' => $validated['check_in'],
            'checkOut' => $validated['check_out'],
            'guestsCount' => (int) $validated['guests_count'],
            'paymentMethods' => PaymentMethod::cases(),
        ]);
    }

    public function store(Request $request, BookingService $bookingService)
    {
        $validated = $request->validate([
            'room_type_id' => ['required', 'integer', 'exists:room_types,id'],
            'check_in' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'check_out' => ['required', 'date_format:Y-m-d', 'after:check_in'],
            'guests_count' => ['required', 'integer', 'min:1'],
            'payment_method' => ['required', Rule::enum(PaymentMethod::class)],
            'comment' => ['nullable', 'string', 'max:5000'],
        ]);

        $booking = $bookingService->createBooking(
            user: $request->user(),
            roomTypeId: (int) $validated['room_type_id'],
            checkIn: $validated['check_in'],
            checkOut: $validated['check_out'],
            guestsCount: (int) $validated['guests_count'],
            paymentMethod: PaymentMethod::from($validated['payment_method']),
            comment: $validated['comment'] ?? null,
        );

        if ($request->expectsJson()) {
            return response()->json($booking, 201);
        }

        return redirect()
            ->route('bookings.show', $booking)
            ->with('status', 'Бронирование подтверждено.');
    }

    public function show(string $id)
    {
        $booking = Booking::with('room.roomType')->findOrFail($id);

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

    public function cancelBooking(Request $request, BookingService $bookingService) {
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

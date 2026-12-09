<?php

namespace App\Http\Controllers;

use App\Enums\PaymentMethod;
use App\Models\RoomType;
use App\Services\BookingService;
use App\Services\PaymentService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class PaymentGatewayController extends Controller
{
    public function show(Request $request, PaymentService $paymentService)
    {
        $validated = $request->validate([
            'room_type_id' => ['required', 'integer', 'exists:room_types,id'],
            'check_in' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'check_out' => ['required', 'date_format:Y-m-d', 'after:check_in'],
            'guests_count' => ['required', 'integer', 'min:1'],
            'comment' => ['nullable', 'string', 'max:5000'],
        ]);

        $roomType = RoomType::findOrFail((int) $validated['room_type_id']);
        $checkIn = Carbon::parse($validated['check_in']);
        $checkOut = Carbon::parse($validated['check_out']);
        $guests = (int) $validated['guests_count'];

        if ($guests > $roomType->capacity) {
            throw ValidationException::withMessages([
                'guests_count' => 'В этом типе комнаты можно разместить не больше '.$roomType->capacity.' гостей.',
            ]);
        }

        $amount = $paymentService->calculateBookingAmount(
            $roomType,
            $validated['check_in'],
            $validated['check_out'],
        );

        return view('payments.checkout', [
            'roomType' => $roomType,
            'checkIn' => $checkIn,
            'checkOut' => $checkOut,
            'guests' => $guests,
            'nights' => (int) $checkIn->diffInDays($checkOut),
            'amount' => (string) $amount,
            'comment' => $validated['comment'] ?? '',
        ]);
    }

    public function pay(Request $request, PaymentService $paymentService, BookingService $bookingService)
    {
        $validated = $request->validate([
            'room_type_id' => ['required', 'integer', 'exists:room_types,id'],
            'check_in' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'check_out' => ['required', 'date_format:Y-m-d', 'after:check_in'],
            'payment_method' => ['required', Rule::in([PaymentMethod::card->value])],
            'guests_count' => ['required', 'integer', 'min:1'],
            'comment' => ['nullable', 'string', 'max:5000'],
        ]);

        DB::transaction(function () use ($request, $validated, $paymentService, $bookingService) {
            $roomType = RoomType::whereKey((int) $validated['room_type_id'])->lockForUpdate()->firstOrFail();

            $amount = $paymentService->calculateBookingAmount(
                $roomType,
                $validated['check_in'],
                $validated['check_out'],
            );

            $payment = $paymentService->createPayment(
                $amount,
                PaymentMethod::from($validated['payment_method']),
            );

            $bookingService->createBooking(
                user: $request->user(),
                roomType: $roomType,
                check_in: $validated['check_in'],
                check_out: $validated['check_out'],
                paymentId: $payment->id,
                guestsCount: (int) $validated['guests_count'],
                comment: $validated['comment'] ?? '',
            );
        });

        return redirect()->route('bookings.mine')
            ->with('status', 'Оплата прошла успешно. Бронирование создано.');
    }
}

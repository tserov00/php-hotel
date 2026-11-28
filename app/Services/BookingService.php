<?php

namespace App\Services;

use App\Enums\BookingStatus;
use App\Enums\PaymentMethod;
use App\Models\Booking;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BookingService
{
    public function __construct(private readonly PaymentService $paymentService) {}

    public function createBooking(
        User $user,
        int $roomTypeId,
        string $checkIn,
        string $checkOut,
        int $guestsCount,
        PaymentMethod $paymentMethod,
        ?string $comment = null,
    ): Booking {
        return DB::transaction(function () use ($user, $roomTypeId, $checkIn, $checkOut, $guestsCount, $paymentMethod, $comment) {
            $roomType = RoomType::query()->findOrFail($roomTypeId);

            if ($guestsCount > $roomType->capacity) {
                throw ValidationException::withMessages([
                    'guests_count' => 'Выбранный тип комнаты не вмещает столько гостей.',
                ]);
            }

            // Lock rooms in a stable order so simultaneous requests cannot assign
            // the same room to overlapping bookings.
            $rooms = Room::query()
                ->where('room_type_id', $roomType->id)
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            $availableRoom = null;

            foreach ($rooms as $room) {
                $conflict = Booking::query()
                    ->where('room_id', $room->id)
                    ->where('status', BookingStatus::confirmed->value)
                    ->where('check_in', '<', $checkOut)
                    ->where('check_out', '>', $checkIn)
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->first(['id']);

                if ($conflict === null) {
                    $availableRoom = $room;
                    break;
                }
            }

            if ($availableRoom === null) {
                throw ValidationException::withMessages([
                    'room_type_id' => 'К сожалению, на выбранные даты свободных комнат этого типа уже нет.',
                ]);
            }

            $nights = CarbonImmutable::parse($checkIn)->diffInDays(CarbonImmutable::parse($checkOut));
            $totalPrice = number_format((float) $roomType->price_per_night * $nights, 2, '.', '');
            $payment = $this->paymentService->createPayment($totalPrice, $paymentMethod);

            $booking = new Booking();
            $booking->user_id = $user->id;
            $booking->room_id = $availableRoom->id;
            $booking->payment_id = $payment->id;
            $booking->check_in = $checkIn;
            $booking->check_out = $checkOut;
            $booking->guests_count = $guestsCount;
            $booking->total_price = $totalPrice;
            $booking->status = BookingStatus::confirmed;
            $booking->comment = $comment;
            $booking->save();

            return $booking;
        }, attempts: 3);
    }

    public function cancelBooking(Booking $booking) {
        if ($booking->status == BookingStatus::canceled) {
            throw ValidationException::withMessages(['booking' => 'Это бронирование уже отменено']);
        }
        $booking->status = BookingStatus::canceled;
        $booking->save();
    }
}

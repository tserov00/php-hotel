<?php

namespace App\Services;

use App\Enums\BookingStatus;
use App\Enums\PaymentMethod;
use App\Models\Booking;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\User;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;
use Brick\Math\BigDecimal;
use Illuminate\Support\Facades\DB;

class BookingService
{
    public function createBooking(User $user, RoomType $roomType,
                                  string $check_in, string $check_out,
                                  PaymentMethod $paymentMethod, int $guestsCount, string $comment){
        if ($guestsCount < 1 || $guestsCount > $roomType->capacity) {
            throw ValidationException::withMessages([
                'guests_count' => 'Количество гостей должно быть от 1 до '.$roomType->capacity.'.',
            ]);
        }

        return DB::transaction(function () use (
        $user, $roomType,
        $check_in, $check_out,
        $paymentMethod, $guestsCount,
        $comment,)
        {
            $checkIn = Carbon::parse($check_in);
            $checkOut = Carbon::parse($check_out);

            $room = Room::query()
            ->where('room_type_id', $roomType->id)
            ->whereNotIn('id', Booking::query()
                ->select('room_id')
                ->where('status', BookingStatus::confirmed->value)
                ->whereNot('check_in', '>=', $checkOut)
                ->whereNot('check_out', '<=', $checkIn))
            ->orderBy('id')
            ->lockForUpdate()
            ->first();

            if ($room===null) {
                throw ValidationException::withMessages([
                    'booking' => 'На эту дату уже существует бронирование',
                ]);
            }

            $price = BigDecimal::of((string) $roomType->price_per_night);
            $nights = (int) $checkIn->diffInDays($checkOut);
            $totalPrice = $price->multipliedBy($nights);

            $payment = (new PaymentService())->createPayment(
                $totalPrice,
                $paymentMethod,
            );

            $booking = new Booking();
            $booking->user_id = $user->id;
            $booking->room_id = $room->id;
            $booking->payment_id = $payment->id;
            $booking->check_in = $checkIn;
            $booking->check_out = $checkOut;
            $booking->guests_count = $guestsCount;
            $booking->status = BookingStatus::confirmed;
            $booking->comment = $comment;
            $booking->save();

            return $booking;
        });
    }

    public function cancelBooking(Booking $booking) {
        if ($booking->status == BookingStatus::canceled) {
            throw ValidationException::withMessages(['booking' => 'Это бронирование уже отменено']);
        }
        $booking->status = BookingStatus::canceled;
        $booking->save();
    }
}

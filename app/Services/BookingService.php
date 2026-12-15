<?php

namespace App\Services;

use App\Enums\BookingStatus;
use App\Enums\BookedServiceStatus;
use App\Enums\PaymentStatus;
use App\Models\Booking;
use App\Models\Room;
use App\Models\RoomHold;
use App\Models\RoomType;
use App\Models\User;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;

class BookingService
{
    private ServiceOrderService $serviceOrderService;
    private PaymentService $paymentService;

    public function __construct(ServiceOrderService $serviceOrderService, PaymentService $paymentService)
    {
        $this->serviceOrderService = $serviceOrderService;
        $this->paymentService = $paymentService;
    }

    private function findAvailableRoom(RoomType $roomType, string $checkIn, string $checkOut): ?Room
    {
        // В SQLite старые даты выезда могут содержать время. В день выезда заезд разрешён.
        $checkIn = Carbon::parse($checkIn)->endOfDay();

        return Room::query()
            ->where('room_type_id', $roomType->id)
            ->whereNotIn('id', Booking::query()
                ->select('room_id')
                ->where('status', BookingStatus::confirmed->value)
                ->whereNot('check_in', '>=', $checkOut)
                ->whereNot('check_out', '<=', $checkIn))
            ->whereNotIn('id', RoomHold::query()
                ->select('room_id')
                ->where('expires_at', '>', now())
                ->whereNot('check_in', '>=', $checkOut)
                ->whereNot('check_out', '<=', $checkIn))
            ->orderBy('id')
            ->lockForUpdate()
            ->first();
    }

    public function holdRoom(User $user, RoomType $roomType, string $checkIn, string $checkOut): RoomHold
    {
        return DB::transaction(function () use ($user, $roomType, $checkIn, $checkOut) {
            // В SQLite начинаем с записи, чтобы два запроса не выбрали один номер.
            RoomHold::where('expires_at', '<=', now())->delete();

            $previous = RoomHold::where('user_id', $user->id)->first();
            if ($previous && $previous->room?->room_type_id == $roomType->id
                && $previous->check_in === $checkIn && $previous->check_out === $checkOut) {
                return $previous;
            }

            $previous?->delete();
            $room = $this->findAvailableRoom($roomType, $checkIn, $checkOut);
            if ($room === null) {
                throw ValidationException::withMessages([
                    'booking' => 'На эти даты свободных номеров этого типа уже нет.',
                ]);
            }

            return RoomHold::create([
                'user_id' => $user->id,
                'room_id' => $room->id,
                'check_in' => $checkIn,
                'check_out' => $checkOut,
                'expires_at' => now()->addMinutes(15),
            ]);
        });
    }

    public function consumeHold(User $user, int $holdId): bool
    {
        // Удаление откатится вместе с платежом, если оплата не пройдёт.
        return RoomHold::whereKey($holdId)
            ->where('user_id', $user->id)
            ->where('expires_at', '>', now())
            ->delete() === 1;
    }

    /* Прежний вариант с подбором комнаты при оплате.
    public function createBooking(User $user, RoomType $roomType,
                                  string $check_in, string $check_out,
                                  int $paymentId, int $guestsCount, string $comment){
        $user = User::whereKey($user->id)->firstOrFail();
        $roomType = RoomType::whereKey($roomType->id)->firstOrFail();
        Payment::whereKey($paymentId)->firstOrFail();

        if ($guestsCount < 1 || $guestsCount > $roomType->capacity) {
            throw ValidationException::withMessages([
                'guests_count' => 'Количество гостей должно быть от 1 до '.$roomType->capacity.'.',
            ]);
        }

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

        if ($room === null) {
            throw ValidationException::withMessages([
                'booking' => 'На эту дату уже существует бронирование',
            ]);
        }

        $booking = new Booking();
        $booking->user_id = $user->id;
        $booking->room_id = $room->id;
        $booking->payment_id = $paymentId;
        $booking->check_in = $checkIn;
        $booking->check_out = $checkOut;
        $booking->guests_count = $guestsCount;
        $booking->status = BookingStatus::confirmed;
        $booking->comment = $comment;
        $booking->save();

        return $booking;
    }

    */

    public function createBooking(User $user, Room $room, string $check_in, string $check_out,
                                  int $paymentId, int $guestsCount, string $comment): Booking
    {
        $booking = new Booking();
        $booking->user_id = $user->id;
        $booking->room_id = $room->id;
        $booking->payment_id = $paymentId;
        $booking->check_in = $check_in;
        $booking->check_out = $check_out;
        $booking->guests_count = $guestsCount;
        $booking->status = BookingStatus::confirmed;
        $booking->comment = $comment;
        $booking->save();

        return $booking;
    }

    public function cancelBooking(Booking $booking): void
    {
        DB::transaction(function () use ($booking) {
            $booking = Booking::whereKey($booking->id)->lockForUpdate()->firstOrFail();
            if ($booking->status == BookingStatus::canceled) {
                throw ValidationException::withMessages(['booking' => 'Это бронирование уже отменено']);
            }
            if ($booking->hasCheckInStarted()) {
                throw ValidationException::withMessages(['booking' => 'Отменить бронирование можно только до даты заезда.']);
            }

            $services = $booking->bookedServices()->where('status', BookedServiceStatus::confirmed->value)
                ->reorder('id')->lockForUpdate()->get();
            foreach ($services as $service) {
                $this->serviceOrderService->cancelBookedService($service);
            }

            $payment = Payment::whereKey($booking->payment_id)->lockForUpdate()->firstOrFail();
            if ($payment->status != PaymentStatus::refunded) {
                $this->paymentService->refundPayment($payment);
            }
            $booking->status = BookingStatus::canceled;
            $booking->save();
        });
    }
}

<?php

namespace App\Services;

use App\Enums\BookingStatus;
use App\Models\Booking;
use Illuminate\Validation\ValidationException;

class BookingService
{
    public function cancelBooking(Booking $booking): void
    {
        if ($booking->status == BookingStatus::canceled) {
            throw ValidationException::withMessages([
                'booking' => 'Это бронирование уже отменено',
            ]);
        }

        $booking->status = BookingStatus::canceled;
        $booking->save();
    }
}

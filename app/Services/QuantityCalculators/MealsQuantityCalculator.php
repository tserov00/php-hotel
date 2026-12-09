<?php

namespace App\Services\QuantityCalculators;

use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Validation\ValidationException;

class MealsQuantityCalculator implements QuantityCalculator
{
    private int $mealsPerDay;

    public function __construct(int $mealsPerDay)
    {
        $this->mealsPerDay = $mealsPerDay;
    }

    public function calculate(Booking $booking, array $parameters): int
    {
        $checkIn = Carbon::parse($booking->check_in)->startOfDay();
        $checkOut = Carbon::parse($booking->check_out)->startOfDay();

        if ($checkOut->lessThanOrEqualTo($checkIn)) {
            throw ValidationException::withMessages([
                'booking' => 'Дата выезда должна быть позже даты заезда.',
            ]);
        }

        $nights = (int) $checkIn->diffInDays($checkOut);
        $people = (int) $booking->guests_count;

        if ($people < 1) {
            throw ValidationException::withMessages([
                'booking' => 'Количество гостей в бронировании должно быть больше нуля.',
            ]);
        }

        return $nights * $people * $this->mealsPerDay;
    }
}

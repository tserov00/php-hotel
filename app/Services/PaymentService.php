<?php

namespace App\Services;

use App\Models\Payment;
use App\Models\RoomType;
use App\Enums\PaymentMethod;
use Brick\Math\BigDecimal;
use Carbon\Carbon;
use Illuminate\Validation\ValidationException;

class PaymentService
{
    public function calculateBookingAmount(RoomType $roomType, string $checkIn, string $checkOut): BigDecimal
    {
        $checkIn = Carbon::parse($checkIn);
        $checkOut = Carbon::parse($checkOut);
        $nights = (int) $checkIn->diffInDays($checkOut);
        $pricePerNight = BigDecimal::of((string) $roomType->price_per_night);

        return $pricePerNight->multipliedBy($nights);
    }

    public function createPayment(BigDecimal $amount, PaymentMethod $method) {
        $random = random_int(1,10);
        if ($random < 3) {
            throw ValidationException::withMessages([
                'payment' => 'Произошла ошибка при попытке оплаты. Попробуйте оплатить ещё раз.',
            ]);
        }

        $payment = Payment::create(['amount' => (string) $amount, 'method' => $method]);
        return $payment;
    }
}

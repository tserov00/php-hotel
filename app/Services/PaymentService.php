<?php

namespace App\Services;

use App\Models\Payment;
use App\Models\RoomType;
use App\Models\Service;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use Brick\Math\BigDecimal;
use Carbon\Carbon;
use Carbon\CarbonImmutable;
use Illuminate\Support\Str;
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

    public function attemptPayment(): void
    {
        $random = random_int(1,10);
        if ($random < 3) {
            throw ValidationException::withMessages([
                'payment' => 'Произошла ошибка при попытке оплаты. Попробуйте оплатить ещё раз.',
            ]);
        }
    }

    public function createPayment(BigDecimal $amount, PaymentMethod $method): Payment
    {
        $this->validateAmount($amount);
        $payment = Payment::create([
            'amount' => (string) $amount,
            'method' => $method,
            'status' => PaymentStatus::confirm,
        ]);
        return $payment;
    }

    public function calculateServiceAmount(Service $service, int $quantity): BigDecimal
    {
        return BigDecimal::of((string) $service->price_per_unit)->multipliedBy($quantity);
    }

    public function calculateBookingOrder(RoomType $roomType, string $checkIn, string $checkOut, array $services): array
    {
        $bookingAmount = $this->calculateBookingAmount($roomType, $checkIn, $checkOut);
        $this->validateAmount($bookingAmount);
        $total = $bookingAmount;

        foreach ($services as $index => $item) {
            $amount = $this->calculateServiceAmount($item['service'], $item['quantity']);
            $this->validateAmount($amount);
            $services[$index]['amount'] = $amount;
            $total = $total->plus($amount);
        }

        return ['booking_amount' => $bookingAmount, 'services' => $services, 'total' => $total];
    }

    private function validateAmount(BigDecimal $amount): void
    {
        if ($amount->isLessThanOrEqualTo(0) || $amount->isGreaterThan('99999999.99')) {
            throw ValidationException::withMessages(['payment' => 'Сумма платежа должна быть больше нуля и не превышать 99 999 999,99.']);
        }
    }

    public function refundPayment(Payment $payment): void
    {
        $payment = Payment::findOrFail($payment->id);

        if ($payment->status == PaymentStatus::refunded) {
            throw ValidationException::withMessages([
                'payment' => 'Этот платёж уже возвращён.',
            ]);
        }

        $payment->status = PaymentStatus::refunded;
        $payment->save();
    }

    /** @return array<string, string> */
    public function monthOptions(): array
    {
        $range = Payment::selectRaw('MIN(created_at) as first_payment, MAX(created_at) as last_payment')->first();
        $current = CarbonImmutable::now()->startOfMonth();
        $first = $current->min($range->first_payment)->startOfYear();
        $last = $current->max($range->last_payment)->startOfMonth();
        $months = [];

        for ($date = $last; $date >= $first; $date = $date->subMonth()) {
            $months[$date->format('Y-m')] = Str::ucfirst($date->locale('ru')->isoFormat('MMMM YYYY'));
        }

        return $months;
    }
}

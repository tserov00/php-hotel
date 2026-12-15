<?php

namespace App\Services;

use App\Enums\PaymentMethod;
use App\Models\BookedService;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\RoomHold;
use App\Models\RoomType;
use App\Models\Service;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CheckoutService
{
    public function __construct(
        private BookingService $bookings,
        private PaymentService $payments,
        private ServiceOrderService $orders,
    ) {}

    public function bookingOrder(RoomType $roomType, array $details): array
    {
        if ($details['guests_count'] > $roomType->capacity) {
            throw ValidationException::withMessages([
                'guests_count' => 'В этом типе комнаты можно разместить не больше '.$roomType->capacity.' гостей.',
            ]);
        }

        $stay = new Booking([
            'check_in' => $details['check_in'],
            'check_out' => $details['check_out'],
            'guests_count' => $details['guests_count'],
        ]);
        $services = $this->orders->prepareSelectedServices($stay, $details['services'] ?? []);

        return $this->payments->calculateBookingOrder($roomType, $details['check_in'], $details['check_out'], $services);
    }

    public function currentHold(User $user, int $holdId, ?array $details): ?RoomHold
    {
        if (!$details || $details['hold_id'] !== $holdId || $details['check_in'] < today()->toDateString()) {
            return null;
        }

        return RoomHold::with('room.roomType')
            ->whereKey($holdId)
            ->where('user_id', $user->id)
            ->where('check_in', $details['check_in'])
            ->where('check_out', $details['check_out'])
            ->where('expires_at', '>', now())
            ->whereHas('room.roomType', fn ($query) => $query->whereKey($details['room_type_id']))
            ->first();
    }

    public function payBooking(User $user, int $holdId, array $details, string $total): bool
    {
        return DB::transaction(function () use ($user, $holdId, $details, $total) {
            $hold = $this->currentHold($user, $holdId, $details);
            if (!$hold || !$this->bookings->consumeHold($user, $holdId)) {
                return false;
            }

            $order = $this->bookingOrder($hold->room->roomType, $details);
            $this->attemptPayment($total, (string) $order['total']);
            $payment = $this->payments->createPayment($order['booking_amount'], PaymentMethod::card);
            $booking = $this->bookings->createBooking(
                $user, $hold->room, $hold->check_in, $hold->check_out,
                $payment->id, $details['guests_count'], $details['comment'] ?? '',
            );

            foreach ($order['services'] as $item) {
                $payment = $this->payments->createPayment($item['amount'], PaymentMethod::card);
                $this->orders->createBookedService($booking, $item['service'], ['quantity' => $item['quantity']], $payment->id);
            }

            return true;
        });
    }

    public function payService(User $user, int $bookingId, int $serviceId, int $quantity, string $total): void
    {
        DB::transaction(function () use ($user, $bookingId, $serviceId, $quantity, $total) {
            $booking = Booking::lockForUpdate()->findOrFail($bookingId);
            abort_unless($booking->user_id == $user->id, 403);
            $service = Service::lockForUpdate()->findOrFail($serviceId);
            $this->orders->validateServiceOrder($booking, $service);
            $quantity = $this->orders->calculateQuantity($booking, $service, ['quantity' => $quantity]);
            $amount = $this->payments->calculateServiceAmount($service, $quantity);

            $this->attemptPayment($total, (string) $amount);
            $payment = $this->payments->createPayment($amount, PaymentMethod::card);
            $this->orders->createBookedService($booking, $service, ['quantity' => $quantity], $payment->id);
        });
    }

    public function changeMealPlan(User $user, int $orderId, int $serviceId, int $previousPaymentId, string $total): void
    {
        DB::transaction(function () use ($user, $orderId, $serviceId, $previousPaymentId, $total) {
            $booking = BookedService::findOrFail($orderId)->booking()->lockForUpdate()->firstOrFail();
            abort_unless($booking->user_id == $user->id || $user->hasRole('admin'), 403);
            $order = BookedService::lockForUpdate()->findOrFail($orderId);
            if ($order->payment_id != $previousPaymentId) {
                throw ValidationException::withMessages(['service' => 'Пакет уже изменён. Вернитесь к заказам.']);
            }

            $service = Service::lockForUpdate()->findOrFail($serviceId);
            $this->orders->validateMealPlanChange($order, $service);
            $quantity = $this->orders->calculateQuantity($booking, $service, []);
            $amount = $this->payments->calculateServiceAmount($service, $quantity);
            $previous = Payment::lockForUpdate()->findOrFail($order->payment_id);

            $this->attemptPayment($total, (string) $amount);
            $payment = $this->payments->createPayment($amount, PaymentMethod::card);
            $this->payments->refundPayment($previous);
            $this->orders->changeMealPlan($order, $service, $payment->id);
        });
    }

    private function attemptPayment(string $shownTotal, string $currentTotal): void
    {
        if ($shownTotal !== $currentTotal) {
            throw ValidationException::withMessages(['amount' => 'Цена изменилась. Обновите страницу и проверьте сумму.']);
        }

        $this->payments->attemptPayment();
    }
}

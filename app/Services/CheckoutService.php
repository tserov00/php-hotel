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
        private BookingService $bookingService,
        private PaymentService $paymentService,
        private ServiceOrderService $serviceOrderService,
    ) {}

    public function prepareBookingOrder(RoomType $roomType, array $bookingData): array
    {
        if ($bookingData['guests_count'] > $roomType->capacity) {
            throw ValidationException::withMessages([
                'guests_count' => 'В этом типе комнаты можно разместить не больше '.$roomType->capacity.' гостей.',
            ]);
        }

        $temporaryBooking = new Booking([
            'check_in' => $bookingData['check_in'],
            'check_out' => $bookingData['check_out'],
            'guests_count' => $bookingData['guests_count'],
        ]);
        $preparedServices = $this->serviceOrderService->prepareSelectedServices(
            $temporaryBooking,
            $bookingData['services'] ?? [],
        );

        return $this->paymentService->calculateBookingOrder(
            $roomType,
            $bookingData['check_in'],
            $bookingData['check_out'],
            $preparedServices,
        );
    }

    public function findActiveRoomHold(User $user, int $roomHoldId, ?array $bookingData): ?RoomHold
    {
        if (!$bookingData || $bookingData['hold_id'] !== $roomHoldId || $bookingData['check_in'] < today()->toDateString()) {
            return null;
        }

        return RoomHold::with('room.roomType')
            ->whereKey($roomHoldId)
            ->where('user_id', $user->id)
            ->where('check_in', $bookingData['check_in'])
            ->where('check_out', $bookingData['check_out'])
            ->where('expires_at', '>', now())
            ->whereHas('room.roomType', fn ($query) => $query->whereKey($bookingData['room_type_id']))
            ->first();
    }

    public function payForBooking(User $user, int $roomHoldId, array $bookingData, string $displayedAmount): bool
    {
        return DB::transaction(function () use ($user, $roomHoldId, $bookingData, $displayedAmount) {
            $roomHold = $this->findActiveRoomHold($user, $roomHoldId, $bookingData);
            if (!$roomHold || !$this->bookingService->consumeHold($user, $roomHoldId)) {
                return false;
            }

            $bookingCost = $this->prepareBookingOrder($roomHold->room->roomType, $bookingData);
            $this->validateAmountAndAttemptPayment($displayedAmount, (string) $bookingCost['total']);
            $bookingPayment = $this->paymentService->createPayment($bookingCost['booking_amount'], PaymentMethod::card);
            $booking = $this->bookingService->createBooking(
                $user, $roomHold->room, $roomHold->check_in, $roomHold->check_out,
                $bookingPayment->id, $bookingData['guests_count'], $bookingData['comment'] ?? '',
            );

            foreach ($bookingCost['services'] as $serviceCost) {
                $servicePayment = $this->paymentService->createPayment($serviceCost['amount'], PaymentMethod::card);
                $this->serviceOrderService->createBookedService(
                    $booking,
                    $serviceCost['service'],
                    ['quantity' => $serviceCost['quantity']],
                    $servicePayment->id,
                );
            }

            return true;
        });
    }

    public function payForService(User $user, int $bookingId, int $serviceId, int $requestedQuantity, string $displayedAmount, ): void
    {
        DB::transaction(function () use ($user, $bookingId, $serviceId, $requestedQuantity, $displayedAmount) {
            $booking = Booking::lockForUpdate()->findOrFail($bookingId);
            abort_unless($booking->user_id == $user->id, 403);
            $service = Service::lockForUpdate()->findOrFail($serviceId);
            $this->serviceOrderService->validateServiceOrder($booking, $service);
            $calculatedQuantity = $this->serviceOrderService->calculateQuantity(
                $booking,
                $service,
                ['quantity' => $requestedQuantity],
            );
            $serviceAmount = $this->paymentService->calculateServiceAmount($service, $calculatedQuantity);

            $this->validateAmountAndAttemptPayment($displayedAmount, (string) $serviceAmount);
            $servicePayment = $this->paymentService->createPayment($serviceAmount, PaymentMethod::card);
            $this->serviceOrderService->createBookedService(
                $booking,
                $service,
                ['quantity' => $calculatedQuantity],
                $servicePayment->id,
            );
        });
    }

    public function changeMealPlan(User $user, int $bookedServiceId, int $newMealPlanId, int $previousPaymentId, string $displayedAmount, ): void
    {
        DB::transaction(function () use ($user, $bookedServiceId, $newMealPlanId, $previousPaymentId, $displayedAmount) {
            $booking = BookedService::findOrFail($bookedServiceId)->booking()->lockForUpdate()->firstOrFail();
            abort_unless($booking->user_id == $user->id || $user->hasRole('admin'), 403);
            $bookedService = BookedService::lockForUpdate()->findOrFail($bookedServiceId);
            if ($bookedService->payment_id != $previousPaymentId) {
                throw ValidationException::withMessages(['service' => 'Пакет уже изменён. Вернитесь к заказам.']);
            }

            $newMealPlan = Service::lockForUpdate()->findOrFail($newMealPlanId);
            $this->serviceOrderService->validateMealPlanChange($bookedService, $newMealPlan);
            $mealQuantity = $this->serviceOrderService->calculateQuantity($booking, $newMealPlan, []);
            $newMealPlanAmount = $this->paymentService->calculateServiceAmount($newMealPlan, $mealQuantity);
            $previousPayment = Payment::lockForUpdate()->findOrFail($bookedService->payment_id);

            $this->validateAmountAndAttemptPayment($displayedAmount, (string) $newMealPlanAmount);
            $newPayment = $this->paymentService->createPayment($newMealPlanAmount, PaymentMethod::card);
            $this->paymentService->refundPayment($previousPayment);
            $this->serviceOrderService->changeMealPlan($bookedService, $newMealPlan, $newPayment->id);
        });
    }

    private function validateAmountAndAttemptPayment(string $displayedAmount, string $calculatedAmount): void
    {
        if ($displayedAmount !== $calculatedAmount) {
            throw ValidationException::withMessages(['amount' => 'Цена изменилась. Обновите страницу и проверьте сумму.']);
        }

        $this->paymentService->attemptPayment();
    }
}

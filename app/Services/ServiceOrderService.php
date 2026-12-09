<?php

namespace App\Services;

use App\Enums\BookingStatus;
use App\Enums\BookedServiceStatus;
use App\Models\BookedService;
use App\Models\Booking;
use App\Models\Service;
use App\Services\QuantityCalculators\QuantityCalculatorResolver;
use Illuminate\Validation\ValidationException;

class ServiceOrderService
{
    private QuantityCalculatorResolver $resolver;

    public function __construct(QuantityCalculatorResolver $resolver)
    {
        $this->resolver = $resolver;
    }

    public function validateServiceOrder(Booking $booking, Service $service): void
    {
        if ($booking->status == BookingStatus::canceled) {
            throw ValidationException::withMessages([
                'booking' => 'Нельзя оформить услугу для отменённого бронирования.',
            ]);
        }

        if ($service->isMealPlan()) {
            $hasMealPlan = $booking->bookedServices()
                ->where('status', BookedServiceStatus::confirmed->value)
                ->whereIn('service_id', Service::whereIn('code', Service::MEAL_PLAN_CODES)->select('id'))
                ->exists();

            if ($hasMealPlan) {
                throw ValidationException::withMessages([
                    'service' => 'Для этого бронирования уже оформлен пакет питания.',
                ]);
            }
        }
    }

    public function createBookedService(Booking $booking, Service $service, array $parameters, int $paymentId): BookedService
    {
        $this->validateServiceOrder($booking, $service);
        $quantity = $this->calculateQuantity($booking, $service, $parameters);

        $bookedService = new BookedService();
        $bookedService->booking_id = $booking->id;
        $bookedService->service_id = $service->id;
        $bookedService->payment_id = $paymentId;
        $bookedService->quantity = $quantity;
        $bookedService->price_per_unit = $service->price_per_unit;
        $bookedService->status = BookedServiceStatus::confirmed;
        $bookedService->save();

        return $bookedService;
    }

    public function cancelBookedService(BookedService $bookedService): void
    {
        if ($bookedService->status == BookedServiceStatus::canceled) {
            throw ValidationException::withMessages([
                'service' => 'Этот заказ услуги уже отменён.',
            ]);
        }

        if ($bookedService->booking->hasCheckInStarted()) {
            throw ValidationException::withMessages([
                'service' => 'Отменить услугу можно только до даты заезда.',
            ]);
        }

        $bookedService->status = BookedServiceStatus::canceled;
        $bookedService->save();
    }

    public function validateMealPlanChange(BookedService $bookedService, Service $service): void
    {
        $booking = $bookedService->booking;

        if ($bookedService->status == BookedServiceStatus::canceled) {
            throw ValidationException::withMessages([
                'service' => 'Нельзя изменить отменённый заказ питания.',
            ]);
        }

        if ($booking->status == BookingStatus::canceled) {
            throw ValidationException::withMessages([
                'booking' => 'Нельзя изменить питание для отменённого бронирования.',
            ]);
        }

        if ($booking->hasCheckInStarted()) {
            throw ValidationException::withMessages([
                'service' => 'Изменить питание можно только до даты заезда.',
            ]);
        }

        if (!$bookedService->service->isMealPlan() || !$service->isMealPlan()) {
            throw ValidationException::withMessages([
                'service' => 'Для смены питания необходимо выбрать пакет питания.',
            ]);
        }

        if ($bookedService->service_id == $service->id) {
            throw ValidationException::withMessages([
                'service' => 'Этот пакет питания уже выбран.',
            ]);
        }
    }

    public function changeMealPlan(BookedService $bookedService, Service $service, int $paymentId): void
    {
        $this->validateMealPlanChange($bookedService, $service);
        $quantity = $this->calculateQuantity($bookedService->booking, $service, []);

        $bookedService->service_id = $service->id;
        $bookedService->payment_id = $paymentId;
        $bookedService->quantity = $quantity;
        $bookedService->price_per_unit = $service->price_per_unit;
        $bookedService->save();
        $bookedService->setRelation('service', $service);
        $bookedService->unsetRelation('payment');
    }

    public function calculateQuantity(Booking $booking, Service $service, array $parameters): int
    {
        $calculator = $this->resolver->resolve($service->code);

        return $calculator->calculate($booking, $parameters);
    }
}

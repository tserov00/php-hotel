<?php

namespace App\Services;

use App\Enums\BookingStatus;
use App\Enums\BookedServiceStatus;
use App\Enums\PaymentStatus;
use App\Models\BookedService;
use App\Models\Booking;
use App\Models\Service;
use App\Models\User;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Services\QuantityCalculators\QuantityCalculatorResolver;
use Illuminate\Validation\ValidationException;

class ServiceOrderService
{
    private QuantityCalculatorResolver $resolver;
    private PaymentService $paymentService;

    public function __construct(QuantityCalculatorResolver $resolver, PaymentService $paymentService)
    {
        $this->resolver = $resolver;
        $this->paymentService = $paymentService;
    }

    public function prepareSelectedServices(Booking $bookingContext, array $selections): array
    {
        Validator::validate(['services' => $selections], [
            'services' => ['array'],
            'services.*' => ['required', 'array:id,quantity'],
            'services.*.id' => ['required', 'integer', 'distinct', 'exists:services,id'],
            'services.*.quantity' => ['sometimes', 'required', 'integer', 'min:1', 'max:4294967295'],
        ]);

        $services = Service::whereIn('id', array_column($selections, 'id'))->orderBy('id')->lockForUpdate()->get()->keyBy('id');
        if ($services->count() !== count($selections)) {
            throw ValidationException::withMessages(['services' => 'Выбранная услуга больше недоступна.']);
        }
        $prepared = [];
        $hasMealPlan = false;

        foreach ($selections as $selection) {
            $service = $services->get($selection['id']);
            if ($service === null) {
                throw ValidationException::withMessages(['services' => 'Выбранная услуга больше недоступна.']);
            }
            if ($service->isMealPlan() && $hasMealPlan) {
                throw ValidationException::withMessages(['services' => 'Выберите только один пакет питания.']);
            }
            if ($service->isMealPlan()) {
                $hasMealPlan = true;
            }

            $quantity = $this->calculateQuantity($bookingContext, $service, $selection);
            $prepared[] = ['service' => $service, 'quantity' => $quantity];
        }

        return $prepared;
    }

    public function validateServiceOrder(Booking $booking, Service $service): void
    {
        $booking = Booking::findOrFail($booking->id);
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
        $booking = Booking::whereKey($booking->id)->firstOrFail();
        User::whereKey($booking->user_id)->firstOrFail();
        Payment::whereKey($paymentId)->firstOrFail();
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
        DB::transaction(function () use ($bookedService) {
            $booking = Booking::whereKey($bookedService->booking_id)->lockForUpdate()->firstOrFail();
            $bookedService = BookedService::whereKey($bookedService->id)->lockForUpdate()->firstOrFail();
            if ($bookedService->status == BookedServiceStatus::canceled) {
                throw ValidationException::withMessages([
                    'service' => 'Этот заказ услуги уже отменён.',
                ]);
            }

            if ($booking->hasCheckInStarted()) {
                throw ValidationException::withMessages([
                    'service' => 'Отменить услугу можно только до даты заезда.',
                ]);
            }

            $payment = Payment::whereKey($bookedService->payment_id)->lockForUpdate()->firstOrFail();
            if ($payment->status != PaymentStatus::refunded) {
                $this->paymentService->refundPayment($payment);
            }
            $bookedService->status = BookedServiceStatus::canceled;
            $bookedService->save();
        });
    }

    public function validateMealPlanChange(BookedService $bookedService, Service $service): void
    {
        $bookedService = BookedService::findOrFail($bookedService->id);
        $booking = Booking::findOrFail($bookedService->booking_id);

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
        $booking = Booking::whereKey($bookedService->booking_id)->firstOrFail();
        User::whereKey($booking->user_id)->firstOrFail();
        $bookedService = BookedService::whereKey($bookedService->id)->firstOrFail();
        Payment::whereKey($paymentId)->firstOrFail();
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

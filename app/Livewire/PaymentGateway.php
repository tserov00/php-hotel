<?php

namespace App\Livewire;

use App\Models\BookedService;
use App\Models\Booking;
use App\Models\Service;
use App\Services\CheckoutService;
use App\Services\PaymentService;
use App\Services\ServiceOrderService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;

#[Layout('layouts.app')]
class PaymentGateway extends Component
{
    #[Locked]
    public ?int $holdId = null;
    #[Locked]
    public ?string $orderKey = null;
    #[Locked]
    public ?int $bookingId = null;
    #[Locked]
    public ?int $mealOrderId = null;
    #[Locked]
    public ?int $previousPaymentId = null;
    #[Locked]
    public ?int $serviceId = null;
    #[Locked]
    public int $quantity = 1;
    #[Locked]
    public string $amount;

    public function mount(
        Request $request,
        CheckoutService $checkoutService,
        PaymentService $paymentService,
        ServiceOrderService $serviceOrderService,
    )
    {
        if ($request->routeIs('checkout.show')) {
            $this->holdId = $request->integer('hold_id');
            $bookingData = session('booking_checkout');
            $roomHold = $checkoutService->findActiveRoomHold(auth()->user(), $this->holdId, $bookingData);
            if (!$roomHold) {
                return $this->returnToSearch();
            }

            $this->orderKey = $bookingData['order_key'];
            $bookingCost = $checkoutService->prepareBookingOrder($roomHold->room->roomType, $bookingData);
            $this->amount = (string) $bookingCost['total'];

            return;
        }

        if ($request->routeIs('checkout.mealPlan.show')) {
            $bookedService = BookedService::findOrFail($request->route('bookedService'));
            $booking = $bookedService->booking()->firstOrFail();
            abort_unless($booking->user_id == auth()->id() || auth()->user()->hasRole('admin'), 403);
            $this->mealOrderId = $bookedService->id;
            $this->previousPaymentId = $bookedService->payment_id;
        } else {
            $booking = Booking::findOrFail($request->route('booking'));
            abort_unless($booking->user_id == auth()->id(), 403);
        }

        $this->bookingId = $booking->id;
        try {
            $request->validate([
                'service_id' => ['required', 'integer', 'exists:services,id'],
                'quantity' => ['sometimes', 'integer', 'min:1', 'max:4294967295'],
            ]);
            $service = Service::findOrFail($request->integer('service_id'));
            if ($this->mealOrderId) {
                $serviceOrderService->validateMealPlanChange($bookedService, $service);
            } else {
                $serviceOrderService->validateServiceOrder($booking, $service);
            }

            $this->serviceId = $service->id;
            $this->quantity = $serviceOrderService->calculateQuantity(
                $booking,
                $service,
                ['quantity' => $request->integer('quantity', 1)],
            );
            $this->amount = (string) $paymentService->calculateServiceAmount($service, $this->quantity);
        } catch (ValidationException $exception) {
            return redirect()->to($this->ordersUrl())->with('error', $exception->getMessage());
        }
    }

    public function pay(CheckoutService $checkoutService)
    {
        $user = auth()->user();
        if ($this->holdId) {
            $bookingData = session('booking_checkout');
            if (!$bookingData || $bookingData['hold_id'] !== $this->holdId) {
                return $this->returnToSearch();
            }
            if ($bookingData['order_key'] !== $this->orderKey) {
                $this->addError('booking', 'Заказ изменился. Обновите страницу и проверьте его перед оплатой.');

                return;
            }

            if (!$checkoutService->payForBooking($user, $this->holdId, $bookingData, $this->amount)) {
                return $this->returnToSearch();
            }

            session()->forget('booking_checkout');

            return redirect()->route('bookings.mine')->with('status', 'Оплата прошла успешно. Бронирование создано.');
        }

        if ($this->mealOrderId) {
            $checkoutService->changeMealPlan(
                $user,
                $this->mealOrderId,
                $this->serviceId,
                $this->previousPaymentId,
                $this->amount,
            );
            $message = 'Пакет питания изменён. Новый платёж подтверждён, предыдущий возвращён.';
        } else {
            $checkoutService->payForService(
                $user,
                $this->bookingId,
                $this->serviceId,
                $this->quantity,
                $this->amount,
            );
            $message = 'Оплата прошла успешно. Услуга оформлена.';
        }

        return redirect()->to($this->ordersUrl())->with('status', $message);
    }

    private function ordersUrl(): string
    {
        if ($this->mealOrderId && auth()->user()->hasRole('admin')) {
            return route('bookings.show', $this->bookingId);
        }

        return route('services.index', $this->bookingId);
    }

    private function returnToSearch()
    {
        $bookingData = session('booking_checkout');
        if ($bookingData && $bookingData['hold_id'] === $this->holdId && $bookingData['check_in'] >= today()->toDateString()) {
            return redirect()->route('search.results', [
                'check_in' => $bookingData['check_in'],
                'check_out' => $bookingData['check_out'],
                'guests' => $bookingData['guests_count'],
            ])->with('error', 'Время на оплату истекло. Выберите номер ещё раз.');
        }

        return redirect()->route('search.index')->with('error', 'Резерв уже недоступен. Выберите номер ещё раз.');
    }

    public function render(CheckoutService $checkoutService)
    {
        if ($this->holdId) {
            $bookingData = session('booking_checkout');
            $roomHold = $checkoutService->findActiveRoomHold(auth()->user(), $this->holdId, $bookingData);
            if (!$roomHold) {
                $this->returnToSearch();

                return '<div></div>';
            }

            $stay = $roomHold;
            $roomType = $roomHold->room->roomType;
            $summary = [
                'service' => null,
                'bookingOrder' => $checkoutService->prepareBookingOrder($roomType, $bookingData),
                'expiresAt' => $roomHold->expires_at,
                'comment' => $bookingData['comment'] ?? '',
                'guests' => $bookingData['guests_count'],
                'backUrl' => route('search.results', [
                    'check_in' => $roomHold->check_in, 'check_out' => $roomHold->check_out,
                    'guests' => $bookingData['guests_count'], 'booking' => $roomType->id,
                    'services' => $bookingData['services'],
                ]),
                'backLabel' => 'Вернуться к выбору комнаты',
                'checkoutDescription' => '',
            ];
        } else {
            $stay = Booking::with('room.roomType')->findOrFail($this->bookingId);
            $roomType = $stay->room->roomType;
            $summary = [
                'service' => Service::findOrFail($this->serviceId),
                'booking' => $stay,
                'comment' => '',
                'guests' => $stay->guests_count,
                'backUrl' => $this->mealOrderId ? route('services.mealPlan.edit', $this->mealOrderId) : $this->ordersUrl(),
                'backLabel' => $this->mealOrderId ? 'Вернуться к выбору питания' : 'Вернуться к выбору услуг',
                'checkoutDescription' => $this->mealOrderId
                    ? 'Вы оплачиваете полную стоимость нового пакета питания. После успешной оплаты предыдущий платёж будет возвращён, а пакет заменён.'
                    : 'Услуга будет оформлена для вашего бронирования только после успешной оплаты.',
            ];
        }

        $checkIn = Carbon::parse($stay->check_in);
        $checkOut = Carbon::parse($stay->check_out);

        return view('livewire.payment-gateway', $summary + [
            'roomType' => $roomType,
            'checkIn' => $checkIn,
            'checkOut' => $checkOut,
            'nights' => (int) $checkIn->diffInDays($checkOut),
        ]);
    }
}

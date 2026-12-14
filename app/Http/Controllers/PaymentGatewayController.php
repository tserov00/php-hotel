<?php

namespace App\Http\Controllers;

use App\Enums\PaymentMethod;
use App\Models\RoomType;
use App\Models\Booking;
use App\Models\BookedService;
use App\Models\Payment;
use App\Models\Service;
use App\Models\User;
use App\Services\BookingService;
use App\Services\PaymentService;
use App\Services\ServiceOrderService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class PaymentGatewayController extends Controller
{
    public function show(Request $request, PaymentService $paymentService, ServiceOrderService $serviceOrderService)
    {
        $validated = $request->validate([
            'room_type_id' => ['required', 'integer', Rule::exists('room_types', 'id')->whereNull('deleted_at')],
            'check_in' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'check_out' => ['required', 'date_format:Y-m-d', 'after:check_in'],
            'guests_count' => ['required', 'integer', 'min:1'],
            'comment' => ['nullable', 'string', 'max:5000'],
            'services' => ['sometimes', 'array', 'max:6'],
        ]);

        $roomType = RoomType::findOrFail((int) $validated['room_type_id']);
        $checkIn = Carbon::parse($validated['check_in']);
        $checkOut = Carbon::parse($validated['check_out']);
        $guests = (int) $validated['guests_count'];

        if ($guests > $roomType->capacity) {
            throw ValidationException::withMessages([
                'guests_count' => 'В этом типе комнаты можно разместить не больше '.$roomType->capacity.' гостей.',
            ]);
        }

        $bookingContext = new Booking([
            'check_in' => $validated['check_in'],
            'check_out' => $validated['check_out'],
            'guests_count' => $guests,
        ]);
        $services = $serviceOrderService->prepareSelectedServices($bookingContext, $validated['services'] ?? []);
        $order = $paymentService->calculateBookingOrder($roomType, $validated['check_in'], $validated['check_out'], $services);
        $selections = [];
        foreach ($services as $item) {
            $selections[] = ['id' => $item['service']->id, 'quantity' => $item['quantity']];
        }

        return view('payments.checkout', [
            'roomType' => $roomType,
            'checkIn' => $checkIn,
            'checkOut' => $checkOut,
            'guests' => $guests,
            'nights' => (int) $checkIn->diffInDays($checkOut),
            'amount' => (string) $order['total'],
            'bookingOrder' => $order,
            'comment' => $validated['comment'] ?? '',
            'service' => null,
            'booking' => null,
            'paymentAction' => route('checkout.pay'),
            'paymentFields' => [
                'room_type_id' => $roomType->id,
                'check_in' => $checkIn->toDateString(),
                'check_out' => $checkOut->toDateString(),
                'guests_count' => $guests,
                'payment_method' => PaymentMethod::card->value,
                'comment' => $validated['comment'] ?? '',
            ],
            'backUrl' => route('search.results', [
                'check_in' => $checkIn->toDateString(),
                'check_out' => $checkOut->toDateString(),
                'guests' => $guests,
                'booking' => $roomType->id,
                'services' => $selections,
            ]),
            'backLabel' => 'Вернуться к выбору комнаты',
            'checkoutDescription' => 'Комната ещё не забронирована. Её доступность будет повторно проверена при оплате.',
        ]);
    }

    public function pay(Request $request, PaymentService $paymentService, BookingService $bookingService, ServiceOrderService $serviceOrderService)
    {
        $validated = $request->validate([
            'room_type_id' => ['required', 'integer', Rule::exists('room_types', 'id')->whereNull('deleted_at')],
            'check_in' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'check_out' => ['required', 'date_format:Y-m-d', 'after:check_in'],
            'payment_method' => ['required', Rule::in([PaymentMethod::card->value])],
            'guests_count' => ['required', 'integer', 'min:1'],
            'comment' => ['nullable', 'string', 'max:5000'],
            'services' => ['sometimes', 'array', 'max:6'],
        ]);

        DB::transaction(function () use ($request, $validated, $paymentService, $bookingService, $serviceOrderService) {
            User::whereKey($request->user()->id)->firstOrFail();
            $roomType = RoomType::whereKey((int) $validated['room_type_id'])->lockForUpdate()->firstOrFail();
            if ((int) $validated['guests_count'] > $roomType->capacity) {
                throw ValidationException::withMessages([
                    'guests_count' => 'В этом типе комнаты можно разместить не больше '.$roomType->capacity.' гостей.',
                ]);
            }
            $bookingContext = new Booking([
                'check_in' => $validated['check_in'],
                'check_out' => $validated['check_out'],
                'guests_count' => $validated['guests_count'],
            ]);
            $services = $serviceOrderService->prepareSelectedServices($bookingContext, $validated['services'] ?? []);
            $order = $paymentService->calculateBookingOrder($roomType, $validated['check_in'], $validated['check_out'], $services);
            $paymentService->attemptPayment();
            $payment = $paymentService->createPayment($order['booking_amount'], PaymentMethod::card);

            $booking = $bookingService->createBooking(
                user: $request->user(),
                roomType: $roomType,
                check_in: $validated['check_in'],
                check_out: $validated['check_out'],
                paymentId: $payment->id,
                guestsCount: (int) $validated['guests_count'],
                comment: $validated['comment'] ?? '',
            );

            foreach ($order['services'] as $item) {
                $servicePayment = $paymentService->createPayment($item['amount'], PaymentMethod::card);
                $serviceOrderService->createBookedService($booking, $item['service'], ['quantity' => $item['quantity']], $servicePayment->id);
            }
        });

        return $this->paymentResponse($request, route('bookings.mine'), 'Оплата прошла успешно. Бронирование создано.');
    }

    public function showService(Request $request, Booking $booking, PaymentService $paymentService, ServiceOrderService $serviceOrderService)
    {
        abort_if($booking->user_id != $request->user()->id, 403);

        try {
            $request->validate([
                'service_id' => ['required', 'integer', 'exists:services,id'],
                'quantity' => ['sometimes', 'required', 'integer', 'min:1', 'max:4294967295'],
            ]);

            $service = Service::findOrFail($request->input('service_id'));
            $serviceOrderService->validateServiceOrder($booking, $service);
            $quantity = $serviceOrderService->calculateQuantity($booking, $service, ['quantity' => $request->input('quantity')]);
        } catch (ValidationException $exception) {
            return redirect()->route('services.index', $booking->id)->withErrors($exception->errors());
        }

        $amount = $paymentService->calculateServiceAmount($service, $quantity);
        $booking->load('room.roomType');
        $checkIn = Carbon::parse($booking->check_in);
        $checkOut = Carbon::parse($booking->check_out);

        return view('payments.checkout', [
            'roomType' => $booking->room->roomType,
            'checkIn' => $checkIn,
            'checkOut' => $checkOut,
            'guests' => $booking->guests_count,
            'nights' => (int) $checkIn->diffInDays($checkOut),
            'amount' => (string) $amount,
            'comment' => '',
            'service' => $service,
            'booking' => $booking,
            'quantity' => $quantity,
            'paymentAction' => route('checkout.service.pay', $booking->id),
            'paymentFields' => [
                'service_id' => $service->id,
                'quantity' => $quantity,
                'payment_method' => PaymentMethod::card->value,
            ],
            'backUrl' => route('services.index', $booking->id),
            'backLabel' => 'Вернуться к выбору услуг',
            'checkoutDescription' => 'Услуга будет оформлена для вашего бронирования только после успешной оплаты.',
        ]);
    }

    public function payService(Request $request, Booking $booking, PaymentService $paymentService, ServiceOrderService $serviceOrderService)
    {
        abort_if($booking->user_id != $request->user()->id, 403);

        $request->validate([
            'service_id' => ['required', 'integer', 'exists:services,id'],
            'quantity' => ['sometimes', 'required', 'integer', 'min:1', 'max:4294967295'],
            'payment_method' => ['required', Rule::in([PaymentMethod::card->value])],
        ]);

        DB::transaction(function () use ($request, $booking, $paymentService, $serviceOrderService) {
            User::whereKey($request->user()->id)->firstOrFail();
            $booking = Booking::where('id', $booking->id)->lockForUpdate()->firstOrFail();
            abort_if($booking->user_id != $request->user()->id, 403);

            $service = Service::where('id', $request->input('service_id'))->lockForUpdate()->firstOrFail();
            $serviceOrderService->validateServiceOrder($booking, $service);
            $parameters = ['quantity' => $request->input('quantity')];
            $quantity = $serviceOrderService->calculateQuantity($booking, $service, $parameters);
            $amount = $paymentService->calculateServiceAmount($service, $quantity);
            $paymentService->attemptPayment();
            $payment = $paymentService->createPayment($amount, PaymentMethod::card);

            $serviceOrderService->createBookedService($booking, $service, $parameters, $payment->id);
        });

        return $this->paymentResponse($request, route('services.index', $booking->id), 'Оплата прошла успешно. Услуга оформлена.');
    }

    public function showMealPlan(Request $request, BookedService $bookedService, PaymentService $paymentService, ServiceOrderService $serviceOrderService)
    {
        $booking = $bookedService->booking()->firstOrFail();
        $user = $request->user();

        if ($booking->user_id != $user->id && !$user->hasRole('admin')) {
            abort(403);
        }

        try {
            $request->validate(['service_id' => ['required', 'integer', 'exists:services,id']]);
            $service = Service::findOrFail($request->input('service_id'));
            $serviceOrderService->validateMealPlanChange($bookedService, $service);
            $quantity = $serviceOrderService->calculateQuantity($booking, $service, []);
        } catch (ValidationException $exception) {
            $redirectUrl = route('services.index', $booking->id);

            if ($user->hasRole('admin')) {
                $redirectUrl = route('bookings.show', $booking->id);
            }

            return redirect()->to($redirectUrl)->withErrors($exception->errors());
        }

        $amount = $paymentService->calculateServiceAmount($service, $quantity);
        $booking->load('room.roomType');
        $checkIn = Carbon::parse($booking->check_in);
        $checkOut = Carbon::parse($booking->check_out);

        return view('payments.checkout', [
            'roomType' => $booking->room->roomType,
            'checkIn' => $checkIn,
            'checkOut' => $checkOut,
            'guests' => $booking->guests_count,
            'nights' => (int) $checkIn->diffInDays($checkOut),
            'amount' => (string) $amount,
            'comment' => '',
            'service' => $service,
            'booking' => $booking,
            'quantity' => $quantity,
            'paymentAction' => route('checkout.mealPlan.pay', $bookedService->id),
            'paymentFields' => [
                'service_id' => $service->id,
                'payment_method' => PaymentMethod::card->value,
            ],
            'backUrl' => route('services.mealPlan.edit', $bookedService->id),
            'backLabel' => 'Вернуться к выбору питания',
            'checkoutDescription' => 'Вы оплачиваете полную стоимость нового пакета питания. После успешной оплаты предыдущий платёж будет возвращён, а пакет заменён.',
        ]);
    }

    public function payMealPlan(Request $request, BookedService $bookedService, PaymentService $paymentService, ServiceOrderService $serviceOrderService)
    {
        $booking = $bookedService->booking()->firstOrFail();
        $user = $request->user();

        if ($booking->user_id != $user->id && !$user->hasRole('admin')) {
            abort(403);
        }

        $request->validate(['service_id' => ['required', 'integer', 'exists:services,id'], 'payment_method' => ['required', Rule::in([PaymentMethod::card->value])]]);

        DB::transaction(function () use ($request, $booking, $bookedService, $paymentService, $serviceOrderService) {
            User::whereKey($request->user()->id)->firstOrFail();
            Booking::where('id', $booking->id)->lockForUpdate()->firstOrFail();
            $bookedService = BookedService::where('id', $bookedService->id)->lockForUpdate()->firstOrFail();
            $service = Service::where('id', $request->input('service_id'))->lockForUpdate()->firstOrFail();
            $serviceOrderService->validateMealPlanChange($bookedService, $service);

            $quantity = $serviceOrderService->calculateQuantity($bookedService->booking, $service, []);
            $amount = $paymentService->calculateServiceAmount($service, $quantity);
            $previousPayment = Payment::where('id', $bookedService->payment_id)->lockForUpdate()->firstOrFail();
            $paymentService->attemptPayment();
            $payment = $paymentService->createPayment($amount, PaymentMethod::card);

            $paymentService->refundPayment($previousPayment);
            $serviceOrderService->changeMealPlan($bookedService, $service, $payment->id);
        });

        $redirectUrl = route('services.index', $booking->id);

        if ($user->hasRole('admin')) {
            $redirectUrl = route('bookings.show', $booking->id);
        }

        return $this->paymentResponse($request, $redirectUrl, 'Пакет питания изменён. Новый платёж подтверждён, предыдущий возвращён.');
    }

    private function paymentResponse(Request $request, string $redirectUrl, string $message)
    {
        if ($request->expectsJson()) {
            $request->session()->flash('status', $message);

            return response()->json(['redirect' => $redirectUrl]);
        }

        return redirect()->to($redirectUrl)->with('status', $message);
    }
}

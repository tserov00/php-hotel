<?php

namespace App\Http\Controllers;

use App\Enums\PaymentMethod;
use App\Models\Room;
use App\Models\RoomHold;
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
    public function reserve(Request $request, BookingService $bookingService, PaymentService $paymentService, ServiceOrderService $serviceOrderService)
    {
        $details = $request->validate([
            'room_type_id' => ['required', 'integer', Rule::exists('room_types', 'id')->whereNull('deleted_at')],
            'check_in' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'check_out' => ['required', 'date_format:Y-m-d', 'after:check_in'],
            'guests_count' => ['required', 'integer', 'min:1'],
            'comment' => ['nullable', 'string', 'max:5000'],
            'services' => ['sometimes', 'array', 'max:6'],
        ]);

        $roomType = RoomType::findOrFail($details['room_type_id']);
        $this->bookingOrder($roomType, $details, $paymentService, $serviceOrderService);
        $hold = $bookingService->holdRoom($request->user(), $roomType, $details['check_in'], $details['check_out']);

        $details['hold_id'] = $hold->id;
        // При смене услуг номер и срок резерва остаются прежними, но заказ меняется.
        $details['order_key'] = hash('sha256', json_encode($details));
        $request->session()->put('booking_checkout', $details);

        return redirect()->route('checkout.show', ['hold_id' => $hold->id]);
    }

    public function show(Request $request, PaymentService $paymentService, ServiceOrderService $serviceOrderService)
    {
        $details = $request->session()->get('booking_checkout');
        $hold = $this->currentHold($request, $details);
        if (!$hold) {
            return $this->returnToSearch($request, $details);
        }

        $roomType = $hold->room->roomType;
        $checkIn = Carbon::parse($hold->check_in);
        $checkOut = Carbon::parse($hold->check_out);
        $guests = (int) $details['guests_count'];
        $order = $this->bookingOrder($roomType, $details, $paymentService, $serviceOrderService);

        return view('payments.checkout', [
            'roomType' => $roomType,
            'checkIn' => $checkIn,
            'checkOut' => $checkOut,
            'guests' => $guests,
            'nights' => (int) $checkIn->diffInDays($checkOut),
            'amount' => (string) $order['total'],
            'bookingOrder' => $order,
            'comment' => $details['comment'] ?? '',
            'service' => null,
            'booking' => null,
            'expiresAt' => $hold->expires_at,
            'paymentAction' => route('checkout.pay'),
            'paymentFields' => [
                'hold_id' => $hold->id,
                'order_key' => $details['order_key'],
                'payment_method' => PaymentMethod::card->value,
            ],
            'backUrl' => route('search.results', [
                'check_in' => $hold->check_in,
                'check_out' => $hold->check_out,
                'guests' => $guests,
                'booking' => $roomType->id,
                'services' => $details['services'] ?? [],
            ]),
            'backLabel' => 'Вернуться к выбору комнаты',
            'checkoutDescription' => 'После оплаты бронирование появится в личном кабинете.',
        ]);
    }

    public function pay(Request $request, PaymentService $paymentService, BookingService $bookingService, ServiceOrderService $serviceOrderService)
    {
        $request->validate([
            'hold_id' => ['required', 'integer'],
            'payment_method' => ['required', Rule::in([PaymentMethod::card->value])],
        ]);

        $details = $request->session()->get('booking_checkout');
        $hold = $this->currentHold($request, $details);
        if (!$hold) {
            return $this->returnToSearch($request, $details);
        }

        if ($request->input('order_key') !== $details['order_key']) {
            throw ValidationException::withMessages([
                'booking' => 'Заказ изменился. Обновите страницу и проверьте его перед оплатой.',
            ]);
        }

        $user = $request->user();
        $paid = DB::transaction(function () use ($user, $hold, $details, $paymentService, $bookingService, $serviceOrderService) {
            if (!$bookingService->consumeHold($user, $hold->id)) {
                return false;
            }

            User::whereKey($user->id)->firstOrFail();
            $room = Room::with('roomType')->find($hold->room_id);
            if (!$room?->roomType || $room->room_type_id != $details['room_type_id'] || $hold->expires_at->isPast()) {
                return false;
            }

            $order = $this->bookingOrder($room->roomType, $details, $paymentService, $serviceOrderService);
            $paymentService->attemptPayment();
            $payment = $paymentService->createPayment($order['booking_amount'], PaymentMethod::card);

            $booking = $bookingService->createBooking(
                user: $user,
                room: $room,
                check_in: $hold->check_in,
                check_out: $hold->check_out,
                paymentId: $payment->id,
                guestsCount: (int) $details['guests_count'],
                comment: $details['comment'] ?? '',
            );

            foreach ($order['services'] as $item) {
                $servicePayment = $paymentService->createPayment($item['amount'], PaymentMethod::card);
                $serviceOrderService->createBookedService($booking, $item['service'], ['quantity' => $item['quantity']], $servicePayment->id);
            }

            return true;
        });

        if (!$paid) {
            return $this->returnToSearch($request, $details);
        }

        $request->session()->forget('booking_checkout');

        return $this->paymentResponse($request, route('bookings.mine'), 'Оплата прошла успешно. Бронирование создано.');
    }

    private function bookingOrder(RoomType $roomType, array $details, PaymentService $paymentService, ServiceOrderService $serviceOrderService): array
    {
        if ($details['guests_count'] > $roomType->capacity) {
            throw ValidationException::withMessages([
                'guests_count' => 'В этом типе комнаты можно разместить не больше '.$roomType->capacity.' гостей.',
            ]);
        }

        $booking = new Booking([
            'check_in' => $details['check_in'],
            'check_out' => $details['check_out'],
            'guests_count' => $details['guests_count'],
        ]);
        $services = $serviceOrderService->prepareSelectedServices($booking, $details['services'] ?? []);

        return $paymentService->calculateBookingOrder($roomType, $details['check_in'], $details['check_out'], $services);
    }

    private function currentHold(Request $request, ?array $details): ?RoomHold
    {
        if (!$details || $details['hold_id'] !== $request->integer('hold_id') || $details['check_in'] < today()->toDateString()) {
            return null;
        }

        return RoomHold::with('room.roomType')
            ->whereKey($details['hold_id'])
            ->where('user_id', $request->user()->id)
            ->where('check_in', $details['check_in'])
            ->where('check_out', $details['check_out'])
            ->where('expires_at', '>', now())
            ->whereHas('room.roomType', fn ($query) => $query->whereKey($details['room_type_id']))
            ->first();
    }

    private function returnToSearch(Request $request, ?array $details)
    {
        $url = route('search.index');
        $message = 'Резерв уже недоступен. Выберите номер ещё раз.';

        if ($details && $details['hold_id'] === $request->integer('hold_id')) {
            $message = 'Дата заезда уже прошла. Выберите новые даты.';
            if ($details['check_in'] >= today()->toDateString()) {
                $message = 'Время на оплату истекло. Выберите номер ещё раз.';
                $url = route('search.results', [
                    'check_in' => $details['check_in'],
                    'check_out' => $details['check_out'],
                    'guests' => $details['guests_count'],
                ]);
            }
        }

        $redirect = redirect()->to($url)->withErrors(['booking' => $message]);
        if ($request->expectsJson()) {
            return response()->json(['redirect' => $url]);
        }

        return $redirect;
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

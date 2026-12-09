<?php

namespace App\Http\Controllers;

use App\Enums\BookedServiceStatus;
use App\Models\BookedService;
use App\Models\Booking;
use App\Models\Service;
use App\Services\PaymentService;
use App\Services\ServiceOrderService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ServiceController extends Controller
{
    public function index(Request $request, Booking $booking, ServiceOrderService $serviceOrderService)
    {
        abort_if($booking->user_id != $request->user()->id, 403);

        $booking->load(['room.roomType', 'bookedServices.service', 'bookedServices.payment']);
        $services = Service::orderByRaw("CASE code
            WHEN 'breakfast' THEN 1
            WHEN 'breakfast_dinner' THEN 2
            WHEN 'meals' THEN 3
            ELSE 4
        END")
            ->orderBy('name')
            ->get();
        $nights = (int) Carbon::parse($booking->check_in)->diffInDays(Carbon::parse($booking->check_out));
        $serviceQuantities = [];
        $hasMealPlan = false;

        foreach ($services as $service) {
            $serviceQuantities[$service->id] = $serviceOrderService->calculateQuantity($booking, $service, ['quantity' => 1]);
        }

        foreach ($booking->bookedServices as $bookedService) {
            if ($bookedService->status == BookedServiceStatus::confirmed && $bookedService->service->isMealPlan()) {
                $hasMealPlan = true;
                break;
            }
        }

        return view('services.index', [
            'booking' => $booking,
            'services' => $services,
            'nights' => $nights,
            'serviceQuantities' => $serviceQuantities,
            'hasMealPlan' => $hasMealPlan,
        ]);
    }

    public function store(Request $request, Booking $booking)
    {
        abort_if($booking->user_id != $request->user()->id, 403);

        $request->validate([
            'service_id' => ['required', 'integer', 'exists:services,id'],
            'quantity' => ['sometimes', 'required', 'integer', 'min:1', 'max:4294967295'],
        ]);

        return redirect()->route('checkout.service.show', [
            'booking' => $booking->id,
            'service_id' => $request->input('service_id'),
            'quantity' => $request->input('quantity'),
        ]);
    }

    public function cancelBookedService(Request $request, BookedService $bookedService, ServiceOrderService $serviceOrderService, PaymentService $paymentService)
    {
        $booking = $bookedService->booking;
        $user = $request->user();

        if ($booking->user_id != $user->id && ! $user->hasRole('admin')) {
            abort(403);
        }

        DB::transaction(function () use ($booking, $bookedService, $serviceOrderService, $paymentService) {
            Booking::where('id', $booking->id)->lockForUpdate()->firstOrFail();
            $bookedService = BookedService::where('id', $bookedService->id)->lockForUpdate()->firstOrFail();

            $serviceOrderService->cancelBookedService($bookedService);
            $paymentService->refundPayment($bookedService->payment);
        });

        if ($user->hasRole('admin')) {
            return redirect()->route('bookings.show', $booking->id)
                ->with('status', 'Заказ услуги отменён. Платёж возвращён.');
        }

        return redirect()->route('services.index', $booking->id)
            ->with('status', 'Заказ услуги отменён. Платёж возвращён.');
    }

    public function editMealPlan(Request $request, BookedService $bookedService, ServiceOrderService $serviceOrderService)
    {
        $booking = $bookedService->booking;
        $user = $request->user();

        if ($booking->user_id != $user->id && !$user->hasRole('admin')) {
            abort(403);
        }

        abort_unless($bookedService->service->isMealPlan(), 404);

        $mealPlans = Service::whereIn('code', Service::MEAL_PLAN_CODES)
            ->where('id', '!=', $bookedService->service_id)
            ->orderBy('id')
            ->get();
        $serviceQuantities = [];

        foreach ($mealPlans as $mealPlan) {
            $serviceQuantities[$mealPlan->id] = $serviceOrderService->calculateQuantity($booking, $mealPlan, []);
        }

        return view('services.editMealPlan', [
            'booking' => $booking,
            'bookedService' => $bookedService,
            'mealPlans' => $mealPlans,
            'serviceQuantities' => $serviceQuantities,
        ]);
    }

    public function changeMealPlan(Request $request, BookedService $bookedService)
    {
        $booking = $bookedService->booking;
        $user = $request->user();

        if ($booking->user_id != $user->id && !$user->hasRole('admin')) {
            abort(403);
        }

        $request->validate([
            'service_id' => ['required', 'integer', 'exists:services,id'],
        ]);

        return redirect()->route('checkout.mealPlan.show', [
            'bookedService' => $bookedService->id,
            'service_id' => $request->input('service_id'),
        ]);
    }
}

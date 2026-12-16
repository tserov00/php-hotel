<?php

namespace Database\Seeders;

use App\Enums\BookedServiceStatus;
use App\Enums\BookingStatus;
use App\Enums\PaymentStatus;
use App\Models\BookedService;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\Room;
use App\Models\Service;
use App\Models\User;
use App\Services\PaymentService;
use App\Services\ServiceOrderService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HistoricalBookingSeeder extends Seeder
{
    public function __construct(
        private PaymentService $payments,
        private ServiceOrderService $orders,
    ) {}

    public function run(): void
    {
        DB::transaction(function () {
            $anna = $this->stay('2026-10-01 09:15:00', 'anna', '111', '2026-10-04', '2026-10-06', 1);
            $this->service($anna, '2026-10-03 14:30:00', 'breakfast');

            $vera = $this->stay('2026-10-06 11:45:00', 'vera', '401', '2026-10-12', '2026-10-15', 3);
            $this->stay('2026-10-08 16:20:00', 'boris', '201', '2026-10-10', '2026-10-11', 2);
            $this->service($vera, '2026-10-11 10:05:00', 'cleaning');

            $elena = $this->stay('2026-10-14 18:40:00', 'elena', '221', '2026-10-24', '2026-10-26', 2);
            $this->service($elena, '2026-10-17 12:10:00', 'crib');
            $this->stay('2026-10-20 15:25:00', 'mikhail', '202', '2026-10-21', '2026-10-24', 2);
            $this->service($elena, '2026-10-22 08:50:00', 'breakfast');

            $igor = $this->stay('2026-10-25 13:35:00', 'igor', '121', '2026-10-29', '2026-10-31', 1);
            $this->service($igor, '2026-10-28 17:00:00', 'laundry', 3);
            $this->stay('2026-10-31 21:10:00', 'gleb', '101', '2026-10-31', '2026-11-02', 1);

            $darya = $this->stay('2026-11-01 08:20:00', 'darya', '421', '2026-11-04', '2026-11-06', 3);
            $this->service($darya, '2026-11-03 15:10:00', 'breakfast');

            $oleg = $this->stay('2026-11-05 11:30:00', 'oleg', '112', '2026-11-11', '2026-11-14', 1);
            $this->service($oleg, '2026-11-09 19:45:00', 'cleaning');

            $natalia = $this->stay('2026-11-12 10:15:00', 'natalia', '402', '2026-11-16', '2026-11-20', 4);
            $this->service($natalia, '2026-11-15 13:55:00', 'laundry', 4);

            $boris = $this->stay('2026-11-17 16:40:00', 'boris', '222', '2026-11-21', '2026-11-24', 1);
            $this->service($boris, '2026-11-20 09:25:00', 'breakfast_dinner');
            $this->stay('2026-11-22 14:05:00', 'anna', '113', '2026-11-25', '2026-11-27', 1);

            $family = $this->stay('2026-11-25 18:30:00', 'vera', '411', '2026-11-29', '2026-12-01', 3);
            $this->service($family, '2026-11-28 12:50:00', 'crib');
            $this->stay('2026-11-30 20:15:00', 'elena', '203', '2026-11-30', '2026-12-03', 2);
        });
    }

    private function stay(string $paidAt, string $guest, string $number, string $checkIn, string $checkOut, int $guests): Booking
    {
        $room = Room::with('roomType')->where('number', $number)->firstOrFail();
        $amount = $this->payments->calculateBookingAmount($room->roomType, $checkIn, $checkOut);
        $payment = $this->payment($paidAt, (string) $amount);

        return Booking::withTrashed()->firstOrCreate(['payment_id' => $payment->id], [
            'user_id' => User::where('email', $guest.'@example.com')->firstOrFail()->id,
            'room_id' => $room->id,
            'check_in' => $checkIn,
            'check_out' => $checkOut,
            'guests_count' => $guests,
            'status' => $payment->status === PaymentStatus::refunded ? BookingStatus::canceled : BookingStatus::confirmed,
            'created_at' => $payment->created_at,
            'updated_at' => $payment->updated_at,
            'deleted_at' => $payment->deleted_at,
        ]);
    }

    private function service(Booking $booking, string $paidAt, string $code, int $quantity = 1): void
    {
        $service = Service::where('code', $code)->firstOrFail();
        $quantity = $this->orders->calculateQuantity($booking, $service, ['quantity' => $quantity]);
        $amount = $this->payments->calculateServiceAmount($service, $quantity);
        $payment = $this->payment($paidAt, (string) $amount);

        BookedService::withTrashed()->firstOrCreate(['payment_id' => $payment->id], [
            'booking_id' => $booking->id,
            'service_id' => $service->id,
            'quantity' => $quantity,
            'price_per_unit' => $service->price_per_unit,
            'status' => $payment->status === PaymentStatus::refunded ? BookedServiceStatus::canceled : BookedServiceStatus::confirmed,
            'created_at' => $payment->created_at,
            'updated_at' => $payment->updated_at,
            'deleted_at' => $payment->deleted_at,
        ]);
    }

    private function payment(string $paidAt, string $amount): Payment
    {
        return Payment::withTrashed()->where('created_at', $paidAt)->where('amount', $amount)->sole();
    }
}

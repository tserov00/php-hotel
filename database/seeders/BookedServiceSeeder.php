<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\BookedService;
use App\Models\Service;
use App\Models\User;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Models\Payment;
use App\Services\QuantityCalculators\QuantityCalculatorResolver;
use Brick\Math\BigDecimal;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BookedServiceSeeder extends Seeder
{
    public function run(): void
    {
        $bookedServices = [
            [
                'email' => 'anna@example.com',
                'check_in' => '2030-05-01',
                'service_code' => 'cleaning',
                'quantity' => 1,
            ],
            [
                'email' => 'boris@example.com',
                'check_in' => '2030-05-10',
                'service_code' => 'crib',
                'quantity' => 1,
            ],
            [
                'email' => 'boris@example.com',
                'check_in' => '2030-05-10',
                'service_code' => 'laundry',
                'quantity' => 2,
            ],
            [
                'email' => 'vera@example.com',
                'check_in' => '2030-05-20',
                'service_code' => 'meals',
            ],
            [
                'email' => 'darya@example.com',
                'check_in' => '2030-05-25',
                'service_code' => 'breakfast_dinner',
            ],
        ];

        $resolver = new QuantityCalculatorResolver();

        foreach ($bookedServices as $bookedService) {
            $user = User::where('email', $bookedService['email'])->firstOrFail();
            $booking = Booking::where('user_id', $user->id)
                ->whereDate('check_in', $bookedService['check_in'])
                ->firstOrFail();
            $service = Service::where('code', $bookedService['service_code'])->firstOrFail();
            $calculator = $resolver->resolve($service->code);
            $quantity = $calculator->calculate($booking, $bookedService);

            if (BookedService::where('booking_id', $booking->id)->where('service_id', $service->id)->exists()) {
                continue;
            }

            DB::transaction(function () use ($booking, $service, $quantity) {
                $amount = BigDecimal::of((string) $service->price_per_unit)->multipliedBy($quantity);
                $payment = Payment::create([
                    'amount' => (string) $amount,
                    'method' => PaymentMethod::card,
                    'status' => PaymentStatus::confirm,
                ]);

                BookedService::create([
                    'booking_id' => $booking->id,
                    'service_id' => $service->id,
                    'payment_id' => $payment->id,
                    'quantity' => $quantity,
                    'price_per_unit' => $service->price_per_unit,
                ]);
            });
        }
    }
}

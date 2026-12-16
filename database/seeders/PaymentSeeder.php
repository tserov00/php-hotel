<?php

namespace Database\Seeders;

use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Models\Payment;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PaymentSeeder extends Seeder
{
    public function run(): void
    {
        $payments = [
            ['2026-10-01 09:15:00', 9000, PaymentMethod::card],
            ['2026-10-03 14:30:00', 1200, PaymentMethod::cash],
            ['2026-10-06 11:45:00', 16500, PaymentMethod::card],
            ['2026-10-08 16:20:00', 3900, PaymentMethod::card, PaymentStatus::refunded],
            ['2026-10-11 10:05:00', 800, PaymentMethod::cash],
            ['2026-10-14 18:40:00', 18000, PaymentMethod::card],
            ['2026-10-17 12:10:00', 1000, PaymentMethod::cash],
            ['2026-10-20 15:25:00', 11700, PaymentMethod::card],
            ['2026-10-22 08:50:00', 2400, PaymentMethod::card, PaymentStatus::refunded],
            ['2026-10-25 13:35:00', 14000, PaymentMethod::card],
            ['2026-10-28 17:00:00', 1500, PaymentMethod::cash],
            ['2026-10-31 21:10:00', 6000, PaymentMethod::card],

            ['2026-11-01 08:20:00', 24000, PaymentMethod::card],
            ['2026-11-03 15:10:00', 3600, PaymentMethod::cash],
            ['2026-11-05 11:30:00', 13500, PaymentMethod::card],
            ['2026-11-09 19:45:00', 800, PaymentMethod::cash, PaymentStatus::refunded],
            ['2026-11-12 10:15:00', 22000, PaymentMethod::card],
            ['2026-11-15 13:55:00', 2000, PaymentMethod::cash],
            ['2026-11-17 16:40:00', 27000, PaymentMethod::card],
            ['2026-11-20 09:25:00', 4200, PaymentMethod::card],
            ['2026-11-22 14:05:00', 9000, PaymentMethod::card, PaymentStatus::refunded],
            ['2026-11-25 18:30:00', 15000, PaymentMethod::card],
            ['2026-11-28 12:50:00', 1000, PaymentMethod::cash],
            ['2026-11-30 20:15:00', 11700, PaymentMethod::card],
        ];

        DB::transaction(function () use ($payments) {
            foreach ($payments as $payment) {
                [$paidAt, $amount, $method] = $payment;

                Payment::withTrashed()->firstOrCreate([
                    'created_at' => $paidAt,
                    'amount' => $amount,
                    'method' => $method,
                ], [
                    'status' => $payment[3] ?? PaymentStatus::confirm,
                    'updated_at' => $paidAt,
                ]);
            }
        });
    }
}

<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Payment;
use App\Models\Room;
use App\Models\User;
use App\Enums\BookingStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use Brick\Math\BigDecimal;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class BookingSeeder extends Seeder
{
    public function run(): void
    {
        $bookings = [
            [
                'email' => 'anna@example.com',
                'room_number' => '101',
                'check_in' => '2030-05-01',
                'check_out' => '2030-05-03',
                'guests_count' => 1,
                'method' => PaymentMethod::card,
                'comment' => 'Тестовое бронирование 1',
            ],
            [
                'email' => 'boris@example.com',
                'room_number' => '211',
                'check_in' => '2030-05-10',
                'check_out' => '2030-05-13',
                'guests_count' => 2,
                'method' => PaymentMethod::cash,
                'comment' => 'Тестовое бронирование 2',
            ],
            [
                'email' => 'vera@example.com',
                'room_number' => '421',
                'check_in' => '2030-05-20',
                'check_out' => '2030-05-22',
                'guests_count' => 3,
                'method' => PaymentMethod::card,
                'comment' => 'Тестовое бронирование 3',
            ],
            [
                'email' => 'gleb@example.com',
                'room_number' => '111',
                'check_in' => '2030-05-05',
                'check_out' => '2030-05-09',
                'guests_count' => 1,
                'method' => PaymentMethod::card,
                'comment' => 'Командировка, тихая комната.',
            ],
            [
                'email' => 'darya@example.com',
                'room_number' => '401',
                'check_in' => '2030-05-25',
                'check_out' => '2030-05-29',
                'guests_count' => 4,
                'method' => PaymentMethod::card,
                'comment' => 'Семейный отдых с детьми.',
            ],
            [
                'email' => 'elena@example.com',
                'room_number' => '221',
                'check_in' => '2030-06-01',
                'check_out' => '2030-06-06',
                'guests_count' => 2,
                'method' => PaymentMethod::cash,
                'comment' => 'Поездка на двоих.',
            ],
            [
                'email' => 'igor@example.com',
                'room_number' => '121',
                'check_in' => '2030-06-10',
                'check_out' => '2030-06-12',
                'guests_count' => 1,
                'method' => PaymentMethod::card,
                'comment' => 'Короткая деловая поездка.',
            ],
        ];

        foreach ($bookings as $bookingData) {
            $user = User::where('email', $bookingData['email'])->firstOrFail();
            $room = Room::with('roomType')
                ->where('number', $bookingData['room_number'])
                ->firstOrFail();

            $checkIn = Carbon::parse($bookingData['check_in']);
            $checkOut = Carbon::parse($bookingData['check_out']);
            $nights = (int) $checkIn->diffInDays($checkOut);

            $booking = Booking::query()
                ->where('user_id', $user->id)
                ->where('room_id', $room->id)
                ->whereDate('check_in', $bookingData['check_in'])
                ->first() ?? new Booking();

            $totalPrice = BigDecimal::of((string) $room->roomType->price_per_night)
                ->multipliedBy($nights);
            $payment = $booking->payment_id
                ? Payment::find($booking->payment_id)
                : null;
            $payment ??= new Payment();
            $payment->amount = (string) $totalPrice;
            $payment->method = $bookingData['method'];
            $payment->status = PaymentStatus::confirm;
            $payment->save();

            $booking->user_id = $user->id;
            $booking->room_id = $room->id;
            $booking->payment_id = $payment->id;
            $booking->check_in = $bookingData['check_in'];
            $booking->check_out = $bookingData['check_out'];
            $booking->guests_count = $bookingData['guests_count'];
            $booking->status = BookingStatus::confirmed;
            $booking->comment = $bookingData['comment'];
            $booking->save();
        }
    }
}

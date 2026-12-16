<?php

namespace App\Services;

use App\Models\BookedService;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\Service;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ArchiveService
{
    public function archiveService(int $serviceId): void
    {
        DB::transaction(function () use ($serviceId) {
            $service = Service::whereKey($serviceId)->first();
            if ($service === null) {
                return;
            }

            $service->delete();
            foreach (BookedService::where('service_id', $serviceId)->pluck('id') as $orderId) {
                $this->archiveBookedService($orderId);
            }
        });
    }

    public function archiveUser(int $userId): void
    {
        if (Auth::id() == $userId && Auth::user()->hasRole('admin')) {
            throw ValidationException::withMessages(['user' => 'Администратор не может архивировать свой аккаунт.']);
        }

        DB::transaction(function () use ($userId) {
            $user = User::whereKey($userId)->first();
            if ($user === null) {
                return;
            }

            $user->delete();
            foreach (Booking::where('user_id', $userId)->pluck('id') as $bookingId) {
                $this->archiveBooking($bookingId);
            }
        });
    }

    public function archiveRoomType(int $roomTypeId): void
    {
        DB::transaction(function () use ($roomTypeId) {
            $roomType = RoomType::whereKey($roomTypeId)->first();
            if ($roomType === null) {
                return;
            }

            $roomType->delete();
            foreach (Room::where('room_type_id', $roomTypeId)->pluck('id') as $roomId) {
                $this->archiveRoom($roomId);
            }
        });
    }

    public function archiveRoom(int $roomId): void
    {
        DB::transaction(function () use ($roomId) {
            $room = Room::whereKey($roomId)->first();
            if ($room === null) {
                return;
            }

            $room->delete();
            foreach (Booking::where('room_id', $roomId)->pluck('id') as $bookingId) {
                $this->archiveBooking($bookingId);
            }
        });
    }

    public function archiveBooking(int $bookingId): void
    {
        DB::transaction(function () use ($bookingId) {
            $booking = Booking::whereKey($bookingId)->first();
            if ($booking === null) {
                return;
            }

            $booking->delete();
            foreach (BookedService::where('booking_id', $bookingId)->pluck('id') as $bookedServiceId) {
                $this->archiveBookedService($bookedServiceId);
            }
            $this->archivePayment($booking->payment_id);
        });
    }

    public function archiveBookedService(int $bookedServiceId): void
    {
        DB::transaction(function () use ($bookedServiceId) {
            $bookedService = BookedService::whereKey($bookedServiceId)->first();
            if ($bookedService === null) {
                return;
            }

            $bookedService->delete();
            $this->archivePayment($bookedService->payment_id);
        });
    }

    public function archivePayment(int $paymentId): void
    {
        DB::transaction(function () use ($paymentId) {
            $payment = Payment::whereKey($paymentId)->first();
            if ($payment === null) {
                return;
            }

            $payment->delete();
            foreach (Booking::where('payment_id', $paymentId)->pluck('id') as $bookingId) {
                $this->archiveBooking($bookingId);
            }
            foreach (BookedService::where('payment_id', $paymentId)->pluck('id') as $bookedServiceId) {
                $this->archiveBookedService($bookedServiceId);
            }
        });
    }
}

<?php

namespace App\Services;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\Room;
use App\Models\RoomHold;
use App\Models\RoomType;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;

class SearchService
{
    public function findRooms(Carbon $checkIn, Carbon $checkOut, int $guests, ?int $userId = null): Collection
    {
        $checkInDate = $checkIn->toDateString();
        $checkOutDate = $checkOut->toDateString();

        $bookedRoomIds = Booking::query()
            ->select('room_id')
            ->where('status', BookingStatus::confirmed)
            ->whereNot(function ($query) use ($checkInDate, $checkOutDate) {
                $query->whereDate('check_in', '>=', $checkOutDate)
                    ->orWhereDate('check_out', '<=', $checkInDate);
            });

        $heldRoomIds = RoomHold::query()
            ->select('room_id')
            ->where('user_id', '!=', $userId ?? 0)
            ->where('expires_at', '>', now())
            ->whereNot(function ($query) use ($checkInDate, $checkOutDate) {
                $query->where('check_in', '>=', $checkOutDate)
                    ->orWhere('check_out', '<=', $checkInDate);
            });

        $availableRoomTypeIds = Room::query()
            ->select('room_type_id')
            ->whereNotIn('id', $bookedRoomIds)
            ->whereNotIn('id', $heldRoomIds);

        return RoomType::query()
            ->where('capacity', '>=', $guests)
            ->whereIn('id', $availableRoomTypeIds)
            ->get();
    }
}

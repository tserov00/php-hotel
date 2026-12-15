<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use App\Models\RoomType;

class SearchService
{
    public function findRooms(Carbon $checkIn, Carbon $checkOut, int $guests, ?int $userId = null) {
        $sqlQuery = $this->sqlQuery();
        $bindings = ["check_in" => $checkIn->toDateString(),
                     "check_out" => $checkOut->toDateString(),
                     "guests_count" => $guests,
                     "user_id" => $userId ?? 0,
                     "now" => now()];
        $rows = DB::select($sqlQuery, $bindings);
        $availableRoomTypes = RoomType::hydrate($rows);
        return $availableRoomTypes;
    }

    public function sqlQuery() {
        return "SELECT rt.*
                FROM room_types AS rt
                WHERE rt.deleted_at IS NULL
                  AND rt.capacity >= :guests_count
                    AND EXISTS (
                        SELECT 1
                        FROM rooms AS r
                        WHERE r.room_type_id = rt.id
                            AND r.deleted_at IS NULL
                            AND NOT EXISTS (
                                SELECT 1
                                FROM bookings AS old_booking
                                WHERE old_booking.room_id = r.id
                                AND old_booking.deleted_at IS NULL
                                AND old_booking.status = 'confirmed'
                                AND NOT (
                                    :check_out <= DATE(old_booking.check_in)
                                    OR :check_in >= DATE(old_booking.check_out)
                                )
                            )
                            AND NOT EXISTS (
                                SELECT 1
                                FROM room_holds AS h
                                WHERE h.room_id = r.id
                                AND h.user_id <> :user_id
                                AND h.expires_at > :now
                                AND NOT (
                                    :check_out <= h.check_in
                                    OR :check_in >= h.check_out
                                )
                            )
                        );";
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use App\Enums\BookingStatus;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['check_in', 'check_out', 'guests_count', 'comment', 'room_id'])]
class Booking extends Model
{
    public function casts() {
        return ['status' => BookingStatus::class];
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function payment(): BelongsTo
    {
        return $this->belongsTo(Payment::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use App\Enums\BookingStatus;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['check_in', 'check_out', 'guests_count', 'comment', 'room_id'])]
class Booking extends Model
{
    use SoftDeletes;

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

    public function bookedServices(): HasMany
    {
        return $this->hasMany(BookedService::class)->orderByDesc('id');
    }

    public function hasCheckInStarted(): bool
    {
        $checkIn = Carbon::parse($this->check_in)->startOfDay();

        return $checkIn->lessThanOrEqualTo(Carbon::today());
    }
}

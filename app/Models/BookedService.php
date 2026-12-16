<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use App\Enums\BookedServiceStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['booking_id', 'service_id', 'payment_id', 'quantity', 'price_per_unit'])]
class BookedService extends Model
{
    use SoftDeletes;

    protected $table = 'booked_services';

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'price_per_unit' => 'decimal:2',
            'status' => BookedServiceStatus::class,
        ];
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class)->withTrashed();
    }

    public function payment(): BelongsTo
    {
        return $this->belongsTo(Payment::class);
    }
}

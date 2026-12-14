<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['amount', 'method', 'status'])]
class Payment extends Model
{
    use SoftDeletes;

    public function bookedServices(): HasMany
    {
        return $this->hasMany(BookedService::class);
    }

    protected function casts(): array{
        return ['method' => PaymentMethod::class,
                'status' => PaymentStatus::class,
                'amount' => 'decimal:2'];
    }
}

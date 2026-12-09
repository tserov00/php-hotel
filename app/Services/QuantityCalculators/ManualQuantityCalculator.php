<?php

namespace App\Services\QuantityCalculators;

use App\Models\Booking;
use Illuminate\Support\Facades\Validator;

class ManualQuantityCalculator implements QuantityCalculator
{
    public function calculate(Booking $booking, array $parameters): int
    {
        $validated = Validator::validate($parameters, [
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        return (int) $validated['quantity'];
    }
}

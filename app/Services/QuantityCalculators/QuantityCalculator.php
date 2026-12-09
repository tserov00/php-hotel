<?php

namespace App\Services\QuantityCalculators;

use App\Models\Booking;

interface QuantityCalculator
{
    public function calculate(Booking $booking, array $parameters): int;
}

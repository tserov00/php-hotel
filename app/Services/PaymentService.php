<?php

namespace App\Services;

use App\Models\Payment;
use App\Enums\PaymentMethod;

class PaymentService
{
    public function createPayment(string $amount, PaymentMethod $method): Payment
    {
        return Payment::create(['amount' => $amount, 'method' => $method]);
    }
}

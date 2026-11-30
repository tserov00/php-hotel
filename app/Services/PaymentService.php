<?php

namespace App\Services;

use App\Models\Payment;
use App\Enums\PaymentMethod;

class PaymentService
{
    public function createPayment(string $amount, PaymentMethod $method) {
        $random = random_int(1,10);
        if ($random < 3) {
            throw new \Exception('Что то пошло не так');
        }

        $payment = Payment::create(['amount' => $amount, 'method' => $method]);
        return $payment;
    }
}

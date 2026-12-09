<?php

namespace App\Enums;

enum PaymentStatus: string
{
    case confirm = 'confirm';
    case refunded = 'refunded';
}

<?php

namespace App\Enums;

enum BookedServiceStatus: string
{
    case confirmed = 'confirmed';
    case canceled = 'canceled';
}

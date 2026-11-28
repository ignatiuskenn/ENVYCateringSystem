<?php

namespace App\Enums;

enum OrderType: string
{
    case Regular = 'regular';
    case Reservation = 'reservation';
}

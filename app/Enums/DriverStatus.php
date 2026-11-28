<?php

namespace App\Enums;

enum DriverStatus: string
{
    case Available = 'available';
    case OnDelivery = 'on_delivery';
    case Inactive = 'inactive';

    public function label(): string
    {
        return match ($this) {
            self::Available => 'Available',
            self::OnDelivery => 'On Delivery',
            self::Inactive => 'Off Duty',
        };
    }
}

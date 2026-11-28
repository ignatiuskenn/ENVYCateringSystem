<?php

namespace App\Enums;

enum UserRole: string
{
    case Admin = 'admin';
    case Customer = 'customer';
    case Driver = 'driver';

    public function homePath(): string
    {
        return match ($this) {
            self::Admin => '/admin',
            self::Driver => '/driver',
            self::Customer => '/customer',
        };
    }
}

<?php

namespace App\Support;

/**
 * Exact integer-centavo money math helper to avoid binary floating-point drift.
 */
final class Money
{
    public static function toCentavos(string|int|float|null $pesos): int
    {
        if ($pesos === null || $pesos === '') {
            return 0;
        }

        return (int) round(((float) $pesos) * 100);
    }

    public static function fromCentavos(int $centavos): string
    {
        return number_format($centavos / 100, 2, '.', '');
    }

    public static function multiply(string|int|float $pesos, int $quantity): string
    {
        return self::fromCentavos(self::toCentavos($pesos) * $quantity);
    }

    public static function add(string|int|float|null ...$amounts): string
    {
        $total = 0;
        foreach ($amounts as $amount) {
            $total += self::toCentavos($amount);
        }

        return self::fromCentavos($total);
    }

    public static function subtract(string|int|float|null $left, string|int|float|null $right): string
    {
        return self::fromCentavos(self::toCentavos($left) - self::toCentavos($right));
    }

    public static function format(string|int|float|null $pesos): string
    {
        return 'PHP '.number_format(self::toCentavos($pesos) / 100, 2);
    }
}

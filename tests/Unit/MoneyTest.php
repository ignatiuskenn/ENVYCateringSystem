<?php

namespace Tests\Unit;

use App\Support\Money;
use PHPUnit\Framework\TestCase;

class MoneyTest extends TestCase
{
    public function test_converts_between_pesos_and_centavos_without_float_drift(): void
    {
        $this->assertSame(10, Money::toCentavos('0.10'));
        $this->assertSame(20, Money::toCentavos(0.20));
        $this->assertSame('0.30', Money::add('0.10', '0.20'));
        $this->assertSame('1250.50', Money::fromCentavos(125050));
    }

    public function test_multiplies_and_subtracts_exact_decimal_strings(): void
    {
        $this->assertSame('749.97', Money::multiply('249.99', 3));
        $this->assertSame('500.00', Money::subtract('650.00', '150.00'));
        $this->assertSame('PHP 1,250.00', Money::format('1250'));
        $this->assertSame('PHP 0.00', Money::format(null));
    }
}

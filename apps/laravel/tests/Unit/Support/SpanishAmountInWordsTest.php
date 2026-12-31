<?php

namespace Tests\Unit\Support;

use App\Support\SpanishAmountInWords;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class SpanishAmountInWordsTest extends TestCase
{
    #[DataProvider('amountProvider')]
    public function test_formats_colombian_peso_amounts_in_words(int|float $amount, string $expected): void
    {
        $this->assertSame($expected, SpanishAmountInWords::format($amount));
    }

    public static function amountProvider(): array
    {
        return [
            'zero' => [0, 'Cero pesos moneda corriente'],
            'one peso' => [1, 'Un peso moneda corriente'],
            'twenty one' => [21, 'Veintiún pesos moneda corriente'],
            'hundred' => [100, 'Cien pesos moneda corriente'],
            'hundred one' => [101, 'Ciento un pesos moneda corriente'],
            'one thousand' => [1000, 'Mil pesos moneda corriente'],
            'fifty thousand' => [50000, 'Cincuenta mil pesos moneda corriente'],
            'five hundred thousand' => [500000, 'Quinientos mil pesos moneda corriente'],
            'one million exact' => [1000000, 'Un millón de pesos moneda corriente'],
            'one million five hundred thousand' => [1500000, 'Un millón quinientos mil pesos moneda corriente'],
            'two million exact' => [2000000, 'Dos millones de pesos moneda corriente'],
            'twenty one million exact' => [21000000, 'Veintiún millones de pesos moneda corriente'],
            'three million four hundred fifty six thousand seven hundred eighty nine' => [
                3456789,
                'Tres millones cuatrocientos cincuenta y seis mil setecientos ochenta y nueve pesos moneda corriente',
            ],
        ];
    }
}

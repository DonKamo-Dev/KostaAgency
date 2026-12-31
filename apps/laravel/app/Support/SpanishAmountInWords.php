<?php

namespace App\Support;

final class SpanishAmountInWords
{
    private const UNITS = [
        0 => '',
        1 => 'un',
        2 => 'dos',
        3 => 'tres',
        4 => 'cuatro',
        5 => 'cinco',
        6 => 'seis',
        7 => 'siete',
        8 => 'ocho',
        9 => 'nueve',
        10 => 'diez',
        11 => 'once',
        12 => 'doce',
        13 => 'trece',
        14 => 'catorce',
        15 => 'quince',
        16 => 'dieciséis',
        17 => 'diecisiete',
        18 => 'dieciocho',
        19 => 'diecinueve',
        20 => 'veinte',
        21 => 'veintiún',
        22 => 'veintidós',
        23 => 'veintitrés',
        24 => 'veinticuatro',
        25 => 'veinticinco',
        26 => 'veintiséis',
        27 => 'veintisiete',
        28 => 'veintiocho',
        29 => 'veintinueve',
    ];

    private const TENS = [
        3 => 'treinta',
        4 => 'cuarenta',
        5 => 'cincuenta',
        6 => 'sesenta',
        7 => 'setenta',
        8 => 'ochenta',
        9 => 'noventa',
    ];

    private const HUNDREDS = [
        1 => 'ciento',
        2 => 'doscientos',
        3 => 'trescientos',
        4 => 'cuatrocientos',
        5 => 'quinientos',
        6 => 'seiscientos',
        7 => 'setecientos',
        8 => 'ochocientos',
        9 => 'novecientos',
    ];

    public static function format(float|int|string $amount): string
    {
        $integer = (int) round(abs((float) $amount));

        if ($integer === 0) {
            return 'Cero pesos moneda corriente';
        }

        $words = self::convertInteger($integer);
        $currency = $integer === 1
            ? 'peso moneda corriente'
            : ($integer % 1_000_000 === 0 ? 'de pesos moneda corriente' : 'pesos moneda corriente');

        $sentence = trim($words.' '.$currency);

        return mb_strtoupper(mb_substr($sentence, 0, 1, 'UTF-8'), 'UTF-8')
            .mb_substr($sentence, 1, null, 'UTF-8');
    }

    private static function convertInteger(int $number): string
    {
        if ($number === 0) {
            return '';
        }

        $parts = [];

        if ($number >= 1_000_000_000_000) {
            $trillions = intdiv($number, 1_000_000_000_000);
            $number %= 1_000_000_000_000;
            $parts[] = $trillions === 1
                ? 'un billón'
                : self::convertInteger($trillions).' billones';
        }

        if ($number >= 1_000_000) {
            $millions = intdiv($number, 1_000_000);
            $number %= 1_000_000;
            $parts[] = $millions === 1
                ? 'un millón'
                : self::convertInteger($millions).' millones';
        }

        if ($number >= 1_000) {
            $thousands = intdiv($number, 1_000);
            $number %= 1_000;
            $parts[] = $thousands === 1
                ? 'mil'
                : self::convertHundreds($thousands).' mil';
        }

        if ($number > 0) {
            $parts[] = self::convertHundreds($number);
        }

        return implode(' ', $parts);
    }

    private static function convertHundreds(int $number): string
    {
        if ($number === 100) {
            return 'cien';
        }

        $parts = [];

        if ($number >= 100) {
            $hundreds = intdiv($number, 100);
            $number %= 100;
            $parts[] = self::HUNDREDS[$hundreds];
        }

        if ($number >= 30) {
            $tens = intdiv($number, 10);
            $units = $number % 10;
            $parts[] = $units > 0
                ? self::TENS[$tens].' y '.self::UNITS[$units]
                : self::TENS[$tens];
        } elseif ($number > 0) {
            $parts[] = self::UNITS[$number];
        }

        return implode(' ', $parts);
    }
}

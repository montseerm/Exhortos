<?php

namespace App\Http\Controllers\Tools;

class NumberFormatter
{
    /**
     * Convierte un número en un texto con formato de dos dígitos.
     *
     * @param int $number The number to be converted.
     * @return string The formatted text representation of the number.
     */
    public static function numberToText(int $number): string
    {
        return sprintf('%02d', $number);
    }

    /**
     * Convierte un texto en su representación numérica.
     *
     * @param string $text The text representation of the number.
     * @return int The converted integer value.
     */
    public static function textToNumber(string $text): int
    {
        return (int) $text;
    }
}

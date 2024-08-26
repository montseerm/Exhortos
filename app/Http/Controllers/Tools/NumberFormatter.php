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
}

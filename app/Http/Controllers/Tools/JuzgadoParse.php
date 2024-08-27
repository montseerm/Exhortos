<?php

namespace App\Http\Controllers\Tools;

class JuzgadoParse
{
    /**
     * Toma el formato 'idJuzgado - nombreJuzgado' y lo convierte en un array.
     * Se utiliza para parsear el campo 'JUZGADO_PROCEDENCIA' en la tabla 'EXHORTO_NACIONAL'.
     * 
     * Ej. '1 - JUZGADO PRIMERO CIVIL'
     *
     * @param string $cadena The string to be parsed.
     * @return array An array containing the parsed values.
     */
    public static function parse($cadena)
    {
        $partes = explode(" - ", $cadena);

        return [
            'id' => (int) isset($partes[0]) ? $partes[0] : null,
            'nombre' => isset($partes[1]) ? $partes[1] : null,
        ];
    }
}

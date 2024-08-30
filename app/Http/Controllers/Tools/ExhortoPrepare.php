<?php

namespace App\Http\Controllers\Tools;

class ExhortoPrepare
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
    public static function juzgadoProcedencia($cadena)
    {
        $partes = explode(" - ", $cadena);

        return [
            'id' => (int) isset($partes[0]) ? $partes[0] : null,
            'nombre' => isset($partes[1]) ? $partes[1] : null,
        ];
    }

    /**
     * Parsea la información de los participantes en un exhorto.
     *
     * @param array $actoras An array of actor data.
     * @param array $demandadas An array of demandada data.
     * @return array An array of formatted participant information.
     */
    public static function participantes($actoras, $demandadas)
    {
        $partes = [];

        foreach ($actoras as $actora) {
            $partes[] = [
                'nombre' => $actora['nombre'],
                'apellidoPaterno' => $actora['primer_apellido'],
                'apellidoMaterno' => $actora['segundo_apellido'],
                'genero' => null,
                'esPersonaMoral' => $actora['tipo_persona'] == 'F' ? false : true,
                'tipoParte' => 1,
                'tipoParteNombre' => 'Actor',
            ];
        }

        foreach ($demandadas as $demandada) {
            $partes[] = [
                'nombre' => $demandada['nombre'],
                'apellidoPaterno' => $demandada['primer_apellido'],
                'apellidoMaterno' => $demandada['segundo_apellido'],
                'genero' => null,
                'esPersonaMoral' => $demandada['tipo_persona'] == 'F' ? false : true,
                'tipoParte' => 2,
                'tipoParteNombre' => 'Demandado',
            ];
        }

        return $partes;
    }

    /**
     * Parsea la información de los archivos adjuntos a un exhorto.
     *
     * @param array $exhortosAdjuntos The array of exhorto attachments to parse.
     * @return array The array of parsed files.
     */
    public static function archivos($exhortosAdjuntos)
    {
        $archivos = [];

        foreach ($exhortosAdjuntos as $archivo) {
            $archivo->tipo = $archivo->TypeDocumentToId($archivo->tipo);
            $archivos[] = [
                'nombreArchivo' => $archivo->nombre_archivo,
                'tipoDocumento' => $archivo->tipo,
            ];
        }

        return $archivos;
    }
}

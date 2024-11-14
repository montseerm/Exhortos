<?php

namespace App\Imports\Servicios;

use App\Models\ServiceModel;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class ServiciosUrl implements ToCollection, WithHeadingRow
{
    /**
     * @param Collection $collection
     */
    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            ServiceModel::create([
                "name" => $row['servicio'],
                'tokens' => [
                    'api' => $row['tokenapi'],
                    'identity' => $row['tokenidentity'],
                ],
                'url' => [
                    'consultar_materias' => $row['consultarmaterias'],
                    'registrar_exhorto' => $row['registrarexhorto'],
                    'archivo_exhorto' => $row['archivoexhorto'],
                    'consultar_exhorto' => $row['consultarexhorto'],
                    'respuesta_exhorto' => $row['respuestaexhorto'],
                    'archivo_respuesta' => $row['archivorespuesta'],
                    'actualizar_exhorto' => $row['actualizarexhorto'],
                    'promocion_exhorto' => $row['registrarpromocion'],
                    'archivo_promocion' => $row['archivopromocion'],
                ],
            ]);
        }
    }
}

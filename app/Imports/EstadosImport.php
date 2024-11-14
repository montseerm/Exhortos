<?php

namespace App\Imports;

use App\Models\EstadoModel;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class EstadosImport implements ToCollection, WithHeadingRow
{
    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            EstadoModel::create([
                "name" => $row['estado'],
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

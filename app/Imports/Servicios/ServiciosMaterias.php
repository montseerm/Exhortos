<?php

namespace App\Imports\Servicios;

use App\Models\ServiceModel;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class ServiciosMaterias implements ToCollection, WithHeadingRow
{
    private $data = [];

    /**
     * @param Collection $collection
     */
    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            $this->data[$row['servicio']]['materias'][] = [
                'clave' => $row['clave'],
                'nombre' => $row['nombre'],
                'descripcion' => $row['descripcion'],
            ];
        }

        foreach ($this->data as $service => $data) {
            $service = ServiceModel::where('name', $service)->first()->update([
                'materias' => $data['materias'],
            ]);
        }
    }
}

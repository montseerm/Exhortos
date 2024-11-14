<?php

namespace App\Imports\Servicios;

use App\Imports\Servicios\ServiciosUrl;
use App\Imports\Servicios\ServiciosMaterias;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class ServiciosImport implements WithMultipleSheets
{
    public function sheets(): array
    {
        return [
            new ServiciosUrl(),
            new ServiciosMaterias(),
        ];
    }
}

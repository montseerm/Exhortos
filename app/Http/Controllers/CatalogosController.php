<?php

namespace App\Http\Controllers;

use App\Models\EstadoModel;
use App\Http\Controllers\Tools\Message;
use App\Http\Controllers\Materia\Materia;

class CatalogosController
{
    public function materiasServices()
    {
        return Message::success("Materias", Materia::services());
    }

    public function materiasByEstado($id)
    {
        return Materia::estado($id);
    }

    public function estados()
    {
        return Message::success("Estados", EstadoModel::select('id', 'name', 'sepomex')->get()->toArray());
    }
}

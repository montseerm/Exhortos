<?php

namespace App\Http\Controllers;

use App\Models\EstadoModel;
use App\Http\Controllers\Tools\Message;
use App\Http\Controllers\Materia\Materia;
use App\Models\ServiceModel;
use Illuminate\Http\Request;

class CatalogosController
{
    public function materiasServices()
    {
        return Message::success("Materias", Materia::services());
    }

    public function materiasByEstado(Request $request, $id)
    {
        $service = ServiceModel::where('tokens.identity', $request->header('X-API-Key'))->first();
        $estado = EstadoModel::where('id', $id)->first();

        return Materia::estado($service, $estado);
    }

    public function estados()
    {
        return Message::success("Estados", EstadoModel::select('id', 'name', 'sepomex')->get()->toArray());
    }
}

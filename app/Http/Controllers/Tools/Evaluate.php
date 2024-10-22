<?php

namespace App\Http\Controllers\Tools;

use App\Models\ServiceModel;
use App\Models\RegistrarModel;
use App\Http\Controllers\Tools\Mongo;

class Evaluate
{
    public static function serviceByMateria($materia)
    {
        return ServiceModel::where('materias', 'elemMatch', ['clave' => $materia])->first();
    }

    public static function serviceByEstado($estado, $exhortoOrigenId)
    {
        $registrar = RegistrarModel::where('from', Mongo::objectId($estado->id))
            ->where('request.exhortoOrigenId', $exhortoOrigenId)
            ->where('response.success', true)
            ->first();

        return ServiceModel::find($registrar->to);
    }
}

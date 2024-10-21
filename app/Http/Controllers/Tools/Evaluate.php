<?php

namespace App\Http\Controllers\Tools;

use App\Models\ServiceModel;

class Evaluate
{
    public static function materia($materia)
    {
        return ServiceModel::where('materias', 'elemMatch', ['clave' => $materia])->first();
    }
}

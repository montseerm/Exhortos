<?php

namespace App\Http\Controllers\Materia;

use App\Models\ServiceModel;

class Materia
{
    public static function show()
    {
        $materias = ServiceModel::raw(function ($collection) {
            return $collection->aggregate([
                ['$unwind' => '$materias'],
                ['$group' => [
                    '_id' => '$materias.clave',
                    'nombre' => ['$first' => '$materias.nombre'],
                    'descripcion' => ['$first' => '$materias.descripcion']
                ]],
                ['$project' => [
                    'clave' => '$_id',
                    'nombre' => '$nombre',
                    'descripcion' => '$descripcion',
                    '_id' => 0 // Excluye el campo _id original
                ]]
            ]);
        });

        return iterator_to_array($materias);
    }
}

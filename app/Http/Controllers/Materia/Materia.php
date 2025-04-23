<?php

namespace App\Http\Controllers\Materia;

use App\Models\ServiceModel;
use App\Models\EstadoModel;
use App\Http\Controllers\Tools\Client;
use App\Exceptions\RecordNotFoundException;

class Materia
{
    public static function services()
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

    public static function estado($id)
    {
        $estado = EstadoModel::where('id', $id)->firstOr(function () use ($id) {
            throw new RecordNotFoundException(
                'No se encontró un estado con el ID especificado.',
                [
                    'id' => $id
                ]
            );
        });

        $client = new Client($estado->url['consultar_materias'], $estado->tokens['api'], 'Consultar Materias');
        $client->setTo($estado);

        $response = $client->get();

        return $response;
    }
}

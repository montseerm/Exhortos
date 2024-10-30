<?php

namespace App\Http\Controllers\Tools;

use App\Models\ServiceModel;
use App\Models\RegistrarExhortoModel;
use App\Models\RegistrarArchivoModel;
use App\Http\Controllers\Tools\Mongo;

class Evaluate
{
    public static function serviceByMateria($materia)
    {
        return ServiceModel::where('materias', 'elemMatch', ['clave' => $materia])->first();
    }

    public static function exhortoFromIdentify($identify, $exhortoOrigenId)
    {
        return RegistrarExhortoModel::where('from', Mongo::objectId($identify->id))
            ->where('request.exhortoOrigenId', $exhortoOrigenId)
            ->where('response.success', true)
            ->first();
    }

    public static function exhortoToIdentify($identify, $exhortoOrigenId)
    {
        return RegistrarExhortoModel::where('to', Mongo::objectId($identify->id))
            ->where('request.exhortoOrigenId', $exhortoOrigenId)
            ->where('response.success', true)
            ->first();
    }

    public static function exhortoByFolioSeguimiento($identify, $folioSeguimiento)
    {
        $registroArchivo = RegistrarArchivoModel::where('response.data.acuse.folioSeguimiento', $folioSeguimiento)
            ->where('response.success', true)
            ->whereHas('registro_exhorto', function ($query) use ($identify) {
                $query->where('from', Mongo::objectId($identify->id));
            })->first();

        return $registroArchivo->registro_exhorto;
    }

    public static function respuestaExhortoToIdentify($identify, $exhortoOrigenId, $respuestaOrigenId)
    {
        $previousExhorto = RegistrarExhortoModel::where('to', Mongo::objectId($identify->id))
            ->where('request.exhortoOrigenId', $exhortoOrigenId)
            ->where('response.success', true)
            ->first();

        return $previousExhorto?->respuestas()
            ->where('request.respuestaOrigenId', $respuestaOrigenId)
            ->where('response.success', true)
            ->first();
    }

    public static function promocionExhorto($identify, $folioSeguimiento, $folioOrigenPromocion)
    {
        $previousExhorto = self::exhortoByFolioSeguimiento($identify, $folioSeguimiento);

        return $previousExhorto?->promociones()
            ->where('request.folioOrigenPromocion', $folioOrigenPromocion)
            ->where('response.success', true)
            ->first();
    }
}

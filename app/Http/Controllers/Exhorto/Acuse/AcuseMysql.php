<?php

namespace App\Http\Controllers\Exhorto\Acuse;

use App\Interfaces\IAcuse;
use App\Models\mysql\ExhortoDiligencia;

class AcuseMysql implements IAcuse
{
    public function show(int $idExhortoOrigen)
    {
        $exhorto = ExhortoDiligencia::where('exhortoId', $idExhortoOrigen)->first();

        return [
            'exhortoOrigenId' => $idExhortoOrigen,
            'folioSeguimiento' => $exhorto->id,
            'fechaHoraRecepcion' => $exhorto->created_at->format('Y-m-d H:i:s'),
            'municipioAreaRecibeId' => $exhorto->municipioTurnadoId,
            'areaRecibeId' => null,
            'areaRecibeNombre' => null,
            'urlInfo' => null,
        ];
    }
}

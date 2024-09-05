<?php

namespace App\Http\Controllers\Exhorto\Acuse;

use App\Interfaces\IAcuse;
use App\Models\ExhortoNacionalModel as ExhortoModel;

class AcuseOracle implements IAcuse
{
    public function show(int $idExhortoOrigen)
    {
        $exhorto = ExhortoModel::where('EXHORTO_ORIGEN_ID', $idExhortoOrigen)->first();

        return [
            'exhortoOrigenId' => $exhorto->exhorto_origen_id,
            'folioSeguimiento' => $exhorto->id,
            'fechaHoraRecepcion' => $exhorto->sys_ins_time,
            'municipioAreaRecibeId' => $exhorto->municipio_destino,
            'areaRecibeId' => $exhorto->expediente?->juicio_id,
            'areaRecibeNombre' => $exhorto->expediente?->juzgado->descripcion,
            'urlInfo' => null,
        ];
    }
}

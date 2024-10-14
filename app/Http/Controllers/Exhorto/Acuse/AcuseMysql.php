<?php

namespace App\Http\Controllers\Exhorto\Acuse;

use App\Interfaces\IAcuse;
use App\Models\mysql\ExhortoDiligencia;

class AcuseMysql implements IAcuse
{
    private $exhortoOrigenId;

    public function __construct($request)
    {
        $this->exhortoOrigenId = $request->input('exhortoOrigenId');
    }

    /**
     * Display the details of an exhorto.
     * 
     * @return array An associative array containing the details of the exhorto.
     */
    public function show()
    {
        $exhorto = ExhortoDiligencia::where('exhortoId', $this->exhortoOrigenId)->first();

        return [
            'exhortoOrigenId' => $exhorto->exhortoOrigenId,
            'folioSeguimiento' => $exhorto->id,
            'fechaHoraRecepcion' => $exhorto->created_at->format('Y-m-d H:i:s'),
            'municipioAreaRecibeId' => $exhorto->municipioTurnadoId,
            'areaRecibeId' => null,
            'areaRecibeNombre' => null,
            'urlInfo' => null,
        ];
    }
}

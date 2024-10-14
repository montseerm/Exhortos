<?php

namespace App\Http\Controllers\Exhorto\Acuse;

use App\Interfaces\IAcuse;
use App\Models\ExhortoNacionalModel as ExhortoModel;

class AcuseOracle implements IAcuse
{
    private $exhortoOrigenId;
    private $folioSeguimiento;

    public function __construct($request)
    {
        $this->exhortoOrigenId = $request->input('exhortoOrigenId');
        $this->folioSeguimiento = $request->input('folioSeguimiento');
    }

    /**
     * Display the details of an exhorto, either by exhortoOrigenId or folioSeguimiento.
     * 
     * @return array An associative array containing the details of the exhorto.
     */
    public function show()
    {
        if ($this->exhortoOrigenId) {
            $exhorto = ExhortoModel::where('EXHORTO_ORIGEN_ID', $this->exhortoOrigenId)->first();
        } else {
            $exhorto = ExhortoModel::find($this->folioSeguimiento);
        }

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

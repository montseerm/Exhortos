<?php

namespace App\Http\Controllers\Exhorto;

use App\Interfaces\IExhorto;
use Illuminate\Support\Facades\DB;
use App\Models\PersonaModel;
use App\Models\ExhortoAdjuntoModel;
use App\Models\ExhortoNacionalModel as ExhortoModel;

class Exhorto implements IExhorto
{
    public function showAcuse(int $id): array
    {
        $exhorto = ExhortoModel::find($id);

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

    public function save($request)
    {
        DB::connection('oracle')->beginTransaction();

        try {
            //Registrar Exhorto Nacional
            $exhortoId = ExhortoModel::registrarExhorto($request);

            //Registrar Personas
            $personas = $request->input('partes');
            foreach ($personas as $persona) {
                PersonaModel::registrarPersona($persona, $exhortoId);
            }

            //Registrar Archivos
            $archivos = $request->input('archivos');
            foreach ($archivos as $archivo) {
                ExhortoAdjuntoModel::registrarArchivo($archivo, $exhortoId);
            }

            DB::connection('oracle')->commit();

            return $exhortoId;
        } catch (\Exception $e) {
            DB::connection('oracle')->rollBack();
            throw new \Exception("Error al guardar los datos: " . $e->getMessage());
        }
    }
}

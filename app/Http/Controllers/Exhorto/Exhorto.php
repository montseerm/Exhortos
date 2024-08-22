<?php

namespace App\Http\Controllers\Exhorto;

use App\Interfaces\IExhorto;
use Illuminate\Support\Facades\DB;
use App\Models\PersonaModel;
use App\Models\ExhortoAdjuntoModel;
use App\Models\ExhortoNacionalModel as ExhortoModel;

class Exhorto implements IExhorto
{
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
                ExhortoAdjuntoModel::registrarActualizarArchivo($archivo, $exhortoId);
            }

            DB::connection('oracle')->commit();

            return $exhortoId;
        } catch (\Exception $e) {
            DB::connection('oracle')->rollBack();
            throw new \Exception("Error al guardar los datos: " . $e->getMessage());
        }
    }
}

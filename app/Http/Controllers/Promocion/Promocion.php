<?php

namespace App\Http\Controllers\Promocion;

use App\Models\PersonaModel;
use App\Interfaces\IPromocion;
use Illuminate\Support\Facades\DB;
use App\Models\Archivo\ExhortoAdjuntoModel_Oracle as ExhortoAdjuntoModel;
use App\Models\ExhortoNacionalDetalle;

class Promocion implements IPromocion
{
    public function save($request)
    {
        DB::connection('oracle')->beginTransaction();

        try {
            //Actualizar Exhorto Nacional
            DB::connection('oracle')->table('OPC.EXHORTO_NACIONAL')
                ->where('ID', $request->folioSeguimiento)
                ->update([
                    'fojas' => $request->fojas,
                    'fecha_origen' => $request->fechaOrigen,
                    'observaciones' => $request->observaciones,
                ]);

            //Registrar Personas
            $personas = $request->input('promoventes');
            foreach ($personas as $persona) {
                PersonaModel::registrarPersona($persona, $request->folioSeguimiento);
            }

            //Registrar Archivos
            $archivos = $request->input('archivos');
            foreach ($archivos as $archivo) {
                ExhortoAdjuntoModel::registrarArchivo($archivo, $request->folioSeguimiento);
            }

            //Registrar Detalle
            ExhortoNacionalDetalle::registrarJSON($request, $request->input('folioSeguimiento'));
            DB::connection('oracle')->commit();
        } catch (\Exception $e) {
            DB::connection('oracle')->rollBack();
            throw new \Exception("Error al guardar los datos: " . $e->getMessage());
        }
    }
}

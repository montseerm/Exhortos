<?php

namespace App\Http\Controllers\Exhorto;

use App\Interfaces\IExhorto;
use Illuminate\Support\Facades\DB;
use App\Models\PersonaModel;
use App\Models\ExhortoNacionalModel as ExhortoModel;

class Exhorto implements IExhorto
{
    public function save($request)
    {
        DB::connection('oracle')->beginTransaction();

        try {
            $exhortoId = ExhortoModel::registrarExhorto($request);

            $personas = $request->input('partes');
            foreach ($personas as $persona) {
                PersonaModel::registrarPersona($persona, $exhortoId);
            }

            DB::connection('oracle')->commit();

            return $exhortoId;
        } catch (\Exception $e) {
            DB::connection('oracle')->rollBack();
            throw new \Exception("Error al guardar los datos: " . $e->getMessage());
        }
    }
}

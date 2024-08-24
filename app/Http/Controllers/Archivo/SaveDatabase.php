<?php

namespace App\Http\Controllers\Archivo;

use Illuminate\Support\Facades\DB;
use App\Models\ExhortoAdjuntoModel;
use App\Interfaces\ISaveArchivo;

class SaveDatabase implements ISaveArchivo
{
    private $file;
    private $idExhortoNacional;

    public function __construct(ExhortoAdjuntoModel $file, $idExhortoNacional)
    {
        $this->file = $file;
        $this->idExhortoNacional = $idExhortoNacional;
    }

    public function save(): bool
    {
        try {
            DB::connection('oracle')->beginTransaction();

            ExhortoAdjuntoModel::actualizarArchivo($this->file, $this->idExhortoNacional);

            DB::connection('oracle')->commit();

            return true;
        } catch (\Exception $e) {
            DB::connection('oracle')->rollBack();
            return false;
        }
    }
}

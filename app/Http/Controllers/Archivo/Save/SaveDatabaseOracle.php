<?php

namespace App\Http\Controllers\Archivo\Save;

use Illuminate\Support\Facades\DB;
use App\Models\ExhortoNacionalModel;
use App\Models\Archivo\ExhortoAdjuntoModel_Oracle as ExhortoAdjuntoModel;
use App\Interfaces\ISaveArchivo;

class SaveDatabaseOracle implements ISaveArchivo
{
    protected $requestFile;
    protected $idExhortoOrigen;
    protected $previousFile;

    public function __construct($requestFile, $idExhortoOrigen)
    {
        $this->requestFile = $requestFile;
        $this->idExhortoOrigen = $idExhortoOrigen;
        $this->previousFile = null;
    }

    /**
     * Retrieves the previous file from the database.
     *
     * @return void
     */
    private function previousFile(): void
    {
        $exhortoNacional = ExhortoNacionalModel::where('EXHORTO_ORIGEN_ID', $this->idExhortoOrigen)->first();

        $this->previousFile = ExhortoAdjuntoModel::where('NOMBRE_ARCHIVO', $this->requestFile->getClientOriginalName())
            ->where('EXHORTO_NAC_ID', $exhortoNacional->id)
            ->first();
    }

    /**
     * Prepare the file for saving to the database.
     *
     * @return void
     */
    private function prepare(): void
    {
        $this->previousFile->archivo = $this->requestFile->get();
        $this->previousFile->tipo = $this->previousFile->TypeDocumentToId($this->previousFile->tipo);
    }

    /**
     * Saves the file in the database.
     *
     * @return bool Returns true if the file is successfully saved, false otherwise.
     */
    public function save(): bool
    {
        $this->previousFile();
        $this->prepare();

        //Guarda el archivo en la base de datos
        try {
            DB::connection('oracle')->beginTransaction();

            ExhortoAdjuntoModel::actualizarArchivo($this->previousFile);

            DB::connection('oracle')->commit();

            return true;
        } catch (\Exception $e) {
            DB::connection('oracle')->rollBack();
            return false;
        }
    }
}

<?php

namespace App\Http\Controllers\Archivo\Save;

use App\Interfaces\ISaveArchivo;
use App\Models\Archivo\ExhortoAdjuntoModel_Mysql as ExhortoAdjuntoModel;
use App\Models\mysql\ExhortoDiligencia as ExhortoNacionalModel;

class SaveDatabaseMysql implements ISaveArchivo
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
        $exhortoNacional = ExhortoNacionalModel::where('exhortoId', $this->idExhortoOrigen)->first();

        $this->previousFile = ExhortoAdjuntoModel::where('nombre_archivo', $this->requestFile->getClientOriginalName())
            ->where('diligencia_nac_id', $exhortoNacional->id)
            ->first();
    }

    /**
     * Prepare the file for saving to the database.
     *
     * @return void
     */
    private function prepare(): void
    {
        $this->previousFile->archivo = base64_encode($this->requestFile->get());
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
            $this->previousFile->save();
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }
}

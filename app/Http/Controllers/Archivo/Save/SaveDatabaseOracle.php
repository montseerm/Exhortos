<?php

namespace App\Http\Controllers\Archivo\Save;

// Models
use App\Models\ExhortoNacionalModel;
use App\Models\Archivo\ExhortoAdjuntoModel_Oracle as ExhortoAdjuntoModel;

// Interfaces
use App\Interfaces\ISaveArchivo;

// Controllers
use App\Http\Controllers\Tools\Message;

// Facades
use Illuminate\Support\Facades\DB;

// Exceptions
use Illuminate\Http\Exceptions\HttpResponseException;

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

        //TODO: Esta validación debe estar en una regla de validación en el request.
        if ($this->previousFile == null) {
            $message = new Message();
            $message->messageFalse(
                'No se encontró el archivo en la base de datos',
                400,
                ['El archivo no existe en la base de datos']
            );

            throw new HttpResponseException($message->response());
        }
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

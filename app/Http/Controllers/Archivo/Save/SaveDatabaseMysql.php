<?php

namespace App\Http\Controllers\Archivo\Save;

// Models
use App\Models\Archivo\ExhortoAdjuntoModel_Mysql as ExhortoAdjuntoModel;
use App\Models\mysql\ExhortoDiligencia as ExhortoNacionalModel;

// Interfaces
use App\Interfaces\ISaveArchivo;

// Controllers
use App\Http\Controllers\Tools\Message;

// Exceptions
use Illuminate\Http\Exceptions\HttpResponseException;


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

        //TODO: Esta validación debe estar en una regla de validación en el request.
        if ($exhortoNacional == null) {
            $message = new Message();
            $message->messageFalse(
                'No se encontró el exhorto en la base de datos',
                400,
                ['El exhorto no existe en la base de datos']
            );

            throw new HttpResponseException($message->response());
        }

        $this->previousFile = ExhortoAdjuntoModel::where('nombre_archivo', $this->requestFile->getClientOriginalName())
            ->where('diligencia_nac_id', $exhortoNacional->id)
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

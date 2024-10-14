<?php

namespace App\Http\Controllers\Archivo\Save;

use App\Interfaces\ISaveArchivo;
use App\Exceptions\customException;
use App\Models\mysql\ExhortoDiligencia as ExhortoNacionalModel;


class SaveDatabaseMysql implements ISaveArchivo
{
    protected $file;
    protected $idExhortoOrigen;
    protected $responseGestorDocumental;

    public function __construct($request)
    {
        $this->file = $request->file('archivo');
        $this->idExhortoOrigen = $request->input('exhortoOrigenId'); //ID Exhorto Origen -> exhorto_origen_id
        $this->responseGestorDocumental = null;
    }

    /**
     * Set the response from the document manager.
     *
     * @param array $responseGestorDocumental
     * @return void
     */
    public function setResponseGestorDocumental($responseGestorDocumental)
    {
        $this->responseGestorDocumental = $responseGestorDocumental;
    }

    /**
     * Validates the file and the response from the document manager.
     *
     * @return void
     */
    private function validate(): void
    {
        if (!$this->responseGestorDocumental) {
            throw new customException(__('exceptions.responseGestorDocumental'), 400);
        }

        if (!$this->file) {
            throw new customException(__('exceptions.file'), 400);
        }
    }

    /**
     * Saves the file in the database.
     *
     * @return bool Returns true if the file is successfully saved, false otherwise.
     */
    public function save(): bool
    {
        $this->validate();

        $exhortoNacional = ExhortoNacionalModel::where('exhortoId', $this->idExhortoOrigen)->firstOr(function () {
            throw new customException(__('exceptions.exhortoOrigen'), 400, "idExhortoOrigen: $this->idExhortoOrigen");
        });

        $archivo = $exhortoNacional->archivos()->where('nombre_archivo', $this->file->getClientOriginalName())->firstOr(function () {
            throw new customException(__('exceptions.previousFile'), 400, "nombreArchivo: {$this->file->getClientOriginalName()}");
        });

        $archivo->idGlobal = $this->responseGestorDocumental['id'];
        $archivo->url = $this->responseGestorDocumental['url'];
        $archivo->save();

        return true;
    }
}

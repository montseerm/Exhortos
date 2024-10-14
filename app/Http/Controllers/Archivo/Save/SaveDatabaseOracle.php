<?php

namespace App\Http\Controllers\Archivo\Save;

use App\Interfaces\ISaveArchivo;
use Illuminate\Support\Facades\DB;
use App\Exceptions\customException;
use App\Models\ExhortoNacionalModel;
use App\Models\Archivo\ExhortoAdjuntoModel_Oracle as ExhortoAdjuntoModel;

class SaveDatabaseOracle implements ISaveArchivo
{
    protected $file;
    protected $idExhortoOrigen;
    protected $folioSeguimiento;
    protected $previousFile;
    protected $responseGestorDocumental;

    public function __construct($request)
    {
        $this->file = $request->file('archivo');
        $this->idExhortoOrigen = $request->input('exhortoOrigenId'); //ID Exhorto Origen -> exhorto_origen_id
        $this->folioSeguimiento = $request->input('folioSeguimiento'); //ID Exhorto Nacional
        $this->previousFile = null;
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
     * Retrieves the previous file from the database.
     *
     * @return void
     */
    private function previousFile(): void
    {
        if ($this->idExhortoOrigen) {
            $this->folioSeguimiento = ExhortoNacionalModel::select('ID')->where('EXHORTO_ORIGEN_ID', $this->idExhortoOrigen)->firstOr(function () {
                throw new customException(__('exceptions.exhortoOrigen'), 400, "idExhortoOrigen: $this->idExhortoOrigen");
            })->id;
        }

        $this->previousFile = ExhortoAdjuntoModel::select('ID', 'NOMBRE_ARCHIVO', 'EXHORTO_NAC_ID', 'TIPO')
            ->where('NOMBRE_ARCHIVO', $this->file->getClientOriginalName())
            ->where('EXHORTO_NAC_ID', $this->folioSeguimiento)
            ->firstOr(function () {
                throw new customException(__('exceptions.previousFile'), 400, "nombreArchivo: {$this->file->getClientOriginalName()}");
            });
    }

    /**
     * Prepare the file for saving to the database.
     *
     * @return void
     */
    private function prepare(): void
    {
        $this->previousFile->tipo = $this->previousFile->TypeDocumentToId($this->previousFile->tipo);
    }

    /**
     * Saves the file in the database.
     *
     * @return bool Returns true if the file is successfully saved, false otherwise.
     */
    public function save(): bool
    {
        $this->validate();
        $this->previousFile();
        $this->prepare();

        //Guarda el archivo en la base de datos
        try {
            DB::connection('oracle')->beginTransaction();

            ExhortoAdjuntoModel::actualizarArchivo($this->previousFile, $this->responseGestorDocumental);

            DB::connection('oracle')->commit();

            return true;
        } catch (customException  $e) {
            DB::connection('oracle')->rollback();

            throw new customException($e->getMessage(), 500, "", $e->getErrors());

            return false;
        }
    }
}

<?php

namespace App\Http\Controllers\Archivo;

use App\Interfaces\IArchivo;
use App\Models\User;
use App\Models\ExhortoAdjuntoModel;
use App\Models\ExhortoNacionalModel as ExhortoModel;
use App\Http\Controllers\Archivo\SaveDatabase;
use Illuminate\Http\Request;

class Archivo implements IArchivo
{
    private $fileName;
    private $fileSize;
    private $fileBinary;
    private $user;

    public function __construct(Request $request)
    {
        $this->user = User::where('token', $request->header('X-API-Key'))->first();
    }

    public function setFileName($fileName)
    {
        $this->fileName = $fileName;
    }

    public function getFileName()
    {
        return $this->fileName;
    }

    public function setFileSize($fileSize)
    {
        $this->fileSize = $fileSize;
    }

    public function getFileSize()
    {
        return $this->fileSize;
    }

    public function setFileBinary($fileBinary)
    {
        $this->fileBinary = $fileBinary;
    }

    public function getFileBinary()
    {
        return $this->fileBinary;
    }

    public function sizeToUnit($size, $precision = 3)
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        $unitIndex = 0;

        while ($size >= 1024 && $unitIndex < count($units) - 1) {
            $size /= 1024;
            $unitIndex++;
        }

        return round($size, $precision) . " {$units[$unitIndex]}";
    }

    public function save($file, $idExhortoOrigen = null)
    {
        // Establece la información del archivo
        $this->setFileName($file->getClientOriginalName());
        $this->setFileSize($this->sizeToUnit($file->getSize()));
        $this->setFileBinary($file->get());

        //Obtiene el id del exhorto nacional
        $exhortoNacional = ExhortoModel::where('EXHORTO_ORIGEN_ID', $idExhortoOrigen)->first();

        if ($this->user->cannot('view', $exhortoNacional)) {
            return [
                'success' => false,
                'message' => 'No tienes los permisos necesarios para agregar un archivo a este exhorto',
                'code' => 401,
            ];
        }

        if (!$exhortoNacional) {
            return [
                'success' => false,
                'code' => 404,
                'message' => 'No existe exhorto relacionado con el id proporcionado'
            ];
        }

        // Verifica el archivo previo y guarda si existe
        $previousFile = ExhortoAdjuntoModel::where('NOMBRE_ARCHIVO', $this->getFileName())
            ->where('EXHORTO_NAC_ID', $exhortoNacional->id)
            ->first();

        if (!$previousFile) {
            return [
                'success' => false,
                'code' => 404,
                'message' => 'No existe archivo previo con el mismo nombre y exhorto nacional'
            ];
        }

        // Actualiza el archivo y guarda en la base de datos
        $previousFile->archivo = $this->getFileBinary();
        $previousFile->tipo = $previousFile->TypeDocumentToId($previousFile->tipo);

        $saveFile = new SaveDatabase($previousFile, $exhortoNacional->id);

        if (!$saveFile->save()) {
            return [
                'success' => false,
                'code' => 500,
                'message' => 'Ocurrió un error al intentar guardar el archivo en la base de datos'
            ];
        }

        return [
            'success' => true,
            'message' => 'Archivo guardado'
        ];
    }
}

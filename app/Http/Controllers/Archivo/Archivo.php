<?php

namespace App\Http\Controllers\Archivo;

use App\Interfaces\IArchivo;
use App\Models\ExhortoAdjuntoModel;
use App\Http\Controllers\Archivo\SaveDatabase;

class Archivo implements IArchivo
{
    private $fileName;
    private $fileSize;
    private $fileBinary;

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

    public function save($file, $idExhortoNacional = null)
    {
        // Establece la información del archivo
        $this->setFileName($file->getClientOriginalName());
        $this->setFileSize($this->sizeToUnit($file->getSize()));
        $this->setFileBinary($file->get());

        // Verifica el archivo previo y guarda si existe
        $previousFile = ExhortoAdjuntoModel::where('NOMBRE_ARCHIVO', $this->getFileName())
            ->where('EXHORTO_NAC_ID', $idExhortoNacional)
            ->first();

        if (!$previousFile) {
            return [
                'success' => false,
                'message' => 'No existe archivo previo con el mismo nombre y exhorto nacional'
            ];
        }

        // Actualiza el archivo y guarda en la base de datos
        $previousFile->archivo = $this->getFileBinary();
        $previousFile->tipo = $previousFile->TypeDocumentToId($previousFile->tipo);

        $saveFile = new SaveDatabase($previousFile, $idExhortoNacional);

        if (!$saveFile->save()) {
            return [
                'success' => false,
                'message' => 'Ocurrió un error al intentar guardar el archivo en la base de datos'
            ];
        }

        return [
            'success' => true,
            'message' => 'Archivo guardado'
        ];
    }
}

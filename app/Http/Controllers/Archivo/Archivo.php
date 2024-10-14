<?php

namespace App\Http\Controllers\Archivo;

use App\Interfaces\IArchivo;
use App\Http\Controllers\Tools\GestorDocumental;
use App\Http\Controllers\Archivo\Save\SaveContext;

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

    private function setProperties($file)
    {
        $this->setFileName($file->getClientOriginalName());
        $this->setFileSize($this->sizeToUnit($file->getSize()));
        $this->setFileBinary($file->get());
    }

    private function saveGestorDocumental($file)
    {
        $gestorDocumental = new GestorDocumental($file);
        $gestorDocumental->setAreaTsjcdmx('EXHORTOS');
        $gestorDocumental->setIdDatoadicional(10);

        return $gestorDocumental->send();
    }

    public function save($file, $strategy)
    {
        // Establece la información del archivo
        $this->setProperties($file);

        // Guarda el archivo en el gestor documental
        $response = $this->saveGestorDocumental($file);

        // Guarda el archivo en la base de datos
        $saveFile = new SaveContext($strategy);
        $saveFile->setResponseGestorDocumental($response);
        $saveFile->save();
    }
}

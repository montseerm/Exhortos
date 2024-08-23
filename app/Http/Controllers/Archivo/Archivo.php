<?php

namespace App\Http\Controllers\Archivo;

use App\Interfaces\IArchivo;
use Illuminate\Support\Facades\DB;
use App\Models\ExhortoAdjuntoModel;

class Archivo implements IArchivo
{
    private $fileName;
    private $fileSize;
    private $fileBinary;

    public function __construct($fileName = null, $fileSize = null, $fileBinary = null)
    {
        $this->fileName = $fileName;
        $this->fileSize = $fileSize;
        $this->fileBinary = $fileBinary;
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

    public static function sizeToUnit($size, $precision = 3)
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        $unitIndex = 0;

        while ($size >= 1024 && $unitIndex < count($units) - 1) {
            $size /= 1024;
            $unitIndex++;
        }

        return round($size, $precision) . " {$units[$unitIndex]}";
    }

    public function save($file, $idExhortoNacional)
    {
        $fileName = $file->getClientOriginalName();
        $fileSize = $this->sizeToUnit($file->getSize());
        $fileBinary = $file->get();

        DB::connection('oracle')->beginTransaction();

        try {
            $previousFile = ExhortoAdjuntoModel::where('NOMBRE_ARCHIVO', $fileName)
                ->where('EXHORTO_NAC_ID', $idExhortoNacional)
                ->first();

            if ($previousFile) {
                $previousFile->archivo = $fileBinary;
                $previousFile->tipo = $previousFile->TypeDocumentToId($previousFile->tipo);

                ExhortoAdjuntoModel::actualizarArchivo($previousFile, $idExhortoNacional);

                $this->setFileName($fileName);
                $this->setFileSize($fileSize);
                $this->setFileBinary($fileBinary);

                DB::connection('oracle')->commit();

                return true;
            } else {
                DB::connection('oracle')->rollBack();
                return false;
            }
        } catch (\Exception $e) {
            DB::connection('oracle')->rollBack();
            throw new \Exception("Error al guardar el archivo " . $e->getMessage());
        }
    }
}

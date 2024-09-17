<?php

namespace App\Http\Controllers\Archivo;

use App\Interfaces\IArchivo;
use App\Models\User;
use App\Models\ExhortoAdjuntoModel;
use App\Models\ExhortoNacionalModel as ExhortoModel;
use App\Http\Controllers\Archivo\Save\SaveContext;
use App\Http\Controllers\Archivo\Save\SaveDatabaseMysql;
use App\Http\Controllers\Archivo\Save\SaveDatabaseOracle;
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

    public function save($file, $idExhortoOrigen = null, $typeSave = null)
    {
        // Establece la información del archivo
        $this->setFileName($file->getClientOriginalName());
        $this->setFileSize($this->sizeToUnit($file->getSize()));
        $this->setFileBinary($file->get());

        switch ($typeSave) {
            case 'exhorto':
                $saveFile = new SaveContext(
                    new SaveDatabaseOracle($file, $idExhortoOrigen)
                );
                break;

            case 'promocion':
                $saveFile = new SaveContext(
                    new SaveDatabaseOracle($file, $idExhortoOrigen)
                );
                break;

            case 'respuesta':
                $saveFile = new SaveContext(
                    new SaveDatabaseMysql($file, $idExhortoOrigen)
                );
                break;
            default:
                return [
                    'success' => false,
                    'code' => 400,
                    'message' => 'Tipo de guardado no válido'
                ];
        }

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

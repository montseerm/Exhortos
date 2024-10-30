<?php

namespace App\Http\Controllers\Tools;

use App\Interfaces\IArchivo;
use App\Http\Controllers\Tools\GestorDocumental;

class Archivo implements IArchivo
{
    private $fileName;
    private $fileSize;
    private $fileBinary;
    private $sha256;
    private $base64;
    private $gestorDocumental;

    public function __construct($file)
    {
        $this->setFileName($file->getClientOriginalName());
        $this->setFileSize($file->getSize());
        $this->setFileBinary($file->get());
        $this->setSha256(hash_file('sha256', $file->getRealPath()));
        $this->setBase64(base64_encode($file->get()));
    }

    private function setFileName($fileName)
    {
        $this->fileName = $fileName;
    }

    public function getFileName()
    {
        return $this->fileName;
    }

    private function setFileSize($fileSize)
    {
        $this->fileSize = $fileSize;
    }

    public function getFileSize()
    {
        return $this->fileSize;
    }

    private function setFileBinary($fileBinary)
    {
        $this->fileBinary = $fileBinary;
    }

    public function getFileBinary()
    {
        return $this->fileBinary;
    }

    private function setSha256($sha256)
    {
        $this->sha256 = $sha256;
    }

    public function getSha256()
    {
        return $this->sha256;
    }

    private function setBase64($base64)
    {
        $this->base64 = $base64;
    }

    public function getBase64()
    {
        return $this->base64;
    }

    private function sizeToUnit($size, $precision = 3)
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        $unitIndex = 0;

        while ($size >= 1024 && $unitIndex < count($units) - 1) {
            $size /= 1024;
            $unitIndex++;
        }

        return round($size, $precision) . " {$units[$unitIndex]}";
    }

    public function save()
    {
        $gestorDocumental = new GestorDocumental($this);
        $gestorDocumental->setAreaTsjcdmx('apiExhortos');
        $gestorDocumental->setIdDatoadicional(10);
        $this->gestorDocumental = $gestorDocumental->send();
    }

    public function info()
    {
        return [
            'name' => $this->getFileName(),
            'size' => $this->sizeToUnit($this->getFileSize()),
            'sha256' => $this->getSha256(),
            // 'base64' => $this->getBase64(),
            // 'gestorDocumental' => $this->gestorDocumental
        ];
    }
}

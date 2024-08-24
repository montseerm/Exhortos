<?php

namespace App\Interfaces;

interface IArchivo
{
    public function setFileName($fileName);
    public function getFileName();
    public function setFileSize($fileSize);
    public function getFileSize();
    public function setFileBinary($fileBinary);
    public function getFileBinary();
    public function save($file, $exhortoId = null);
}

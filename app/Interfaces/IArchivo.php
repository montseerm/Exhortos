<?php

namespace App\Interfaces;

interface IArchivo
{
    public function getFileName();
    public function getFileSize();
    public function getFileBinary();
    public function getSha256();
    public function getBase64();
    public function save();
    public function info();
}

<?php

namespace App\Interfaces;

interface ISaveArchivo
{
    public function setResponseGestorDocumental($responseGestorDocumental);
    public function save(): bool;
}

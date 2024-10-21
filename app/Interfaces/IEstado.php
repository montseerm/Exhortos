<?php

namespace App\Interfaces;

interface IEstado
{
    public function show($token);
    public function save($name, $token, $urls);
}

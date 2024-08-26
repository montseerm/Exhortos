<?php

namespace App\Interfaces;

interface IExhorto
{
    public function showAcuse(int $id): array;
    public function save($data);
}

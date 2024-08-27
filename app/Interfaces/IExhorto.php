<?php

namespace App\Interfaces;

interface IExhorto
{
    public function show(int $id = null): array;
    public function showAcuse(int $id): array;
    public function save($data);
}

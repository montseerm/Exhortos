<?php

namespace App\Interfaces;

use App\Models\User;

interface IExhorto
{
    public function show(int $id = null): array;
    public function showAcuse(int $id): array;
    public function update($data);
    public function save($data);
    public function saveRespuesta($data);
}

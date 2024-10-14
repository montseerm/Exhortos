<?php

namespace App\Interfaces;

use App\Interfaces\IAcuse;

interface IExhorto
{
    public function show(int $id = null): array;
    public function showAcuse(IAcuse $strategy): array;
    public function update($data);
    public function save($data);
    public function saveRespuesta($data);
}

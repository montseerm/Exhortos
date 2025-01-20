<?php

namespace App\Http\Controllers;

use App\Models\EstadoModel;
use App\Models\ServiceModel;

class TokenLigasController
{
    public function index()
    {
        return view('administracion.token-ligas');
    }

    private function chooseModel($identityType)
    {
        switch ($identityType) {
            case 'Estado':
                return new EstadoModel();
            case 'Servicio':
                return new ServiceModel();
        }
    }

    public function catalog($identityType)
    {
        return $this->chooseModel($identityType)->select('id', 'name')->get();
    }

    public function find($id, $identityType)
    {
        return $this->chooseModel($identityType)->find($id);
    }

    public function update($id, $data, $identityType)
    {
        return $this->chooseModel($identityType)->find($id)->update($data);
    }
}

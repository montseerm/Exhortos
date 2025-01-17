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

    public static function estados()
    {
        return EstadoModel::select('id', 'name')->get();
    }

    public static function servicios()
    {
        return ServiceModel::select('id', 'name')->get();
    }

    public static function findEstado($id)
    {
        return EstadoModel::find($id);
    }

    public static function findService($id)
    {
        return ServiceModel::find($id);
    }

    public static function updateEstado($id, $data)
    {
        return EstadoModel::find($id)->update($data);
    }

    public static function updateService($id, $data)
    {
        return ServiceModel::find($id)->update($data);
    }
}

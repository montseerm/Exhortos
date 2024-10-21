<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\Receive\RegistrarExhortoRequest;
use App\Http\Controllers\Tools\Evaluate;
use App\Http\Controllers\Exhorto\Exhorto;
use App\Models\EstadoModel;

class ReceiveController extends Controller
{
    private $estado;
    private $servicio;

    public function __construct(Request $request)
    {
        $this->estado = EstadoModel::where('token', $request->header('X-API-Key'))->first();
        $this->servicio = Evaluate::materia($request->input('materiaClave'));
    }

    public function registrarExhorto(RegistrarExhortoRequest $request, $type = 'receive')
    {
        $fromEstado = $this->estado;
        $toServicio = $this->servicio;

        $exhorto = new Exhorto();

        return $exhorto->registrarExhorto($type, $fromEstado, $toServicio, $request);
    }
}

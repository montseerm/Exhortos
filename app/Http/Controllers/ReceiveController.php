<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\Receive\ArchivoExhortoRequest;
use App\Http\Requests\Receive\RegistrarExhortoRequest;
use App\Http\Controllers\Tools\Evaluate;
use App\Http\Controllers\Exhorto\Exhorto;
use App\Models\EstadoModel;

class ReceiveController extends Controller
{
    private $estado;

    public function __construct(Request $request)
    {
        $this->estado = EstadoModel::where('token', $request->header('X-API-Key'))->first();
    }

    public function registrarExhorto(RegistrarExhortoRequest $request, $type = 'receive')
    {
        $fromEstado = $this->estado;
        $toServicio = Evaluate::serviceByMateria($request->input('materiaClave'));

        $exhorto = new Exhorto();

        return $exhorto->registrarExhorto($type, $fromEstado, $toServicio, $request);
    }

    public function archivoExhorto(ArchivoExhortoRequest $request, $type = 'receive')
    {
        $fromEstado = $this->estado;
        $toServicio = Evaluate::serviceByEstado($fromEstado, $request->input('exhortoOrigenId'));

        $exhorto = new Exhorto();

        return $exhorto->archivoExhorto($type, $fromEstado, $toServicio, $request);
    }
}

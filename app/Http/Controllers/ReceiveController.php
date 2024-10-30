<?php

namespace App\Http\Controllers;

use App\Models\EstadoModel;
use App\Models\ServiceModel;

use App\Http\Controllers\Tools\Message;
use App\Http\Controllers\Tools\Evaluate;
use App\Http\Controllers\Materia\Materia;
use App\Http\Controllers\Exhorto\Exhorto;
use App\Http\Controllers\Promocion\Promocion;
use App\Http\Controllers\Respuesta\Respuesta;
use App\Http\Controllers\Actualizar\Actualizar;

use Illuminate\Http\Request;
use App\Http\Requests\ArchivoExhortoRequest;
use App\Http\Requests\RegistrarExhortoRequest;
use App\Http\Requests\RespuestaExhortoRequest;
use App\Http\Requests\ArchivoRespuestaRequest;
use App\Http\Requests\PromocionExhortoRequest;
use App\Http\Requests\ArchivoPromocionRequest;
use App\Http\Requests\ActualizarExhortoRequest;

class ReceiveController
{
    private $estado;

    public function __construct(Request $request)
    {
        $this->estado = EstadoModel::where('tokens.identity', $request->header('X-API-Key'))->first();
    }

    public function catalogoMaterias()
    {
        return Message::success("Materias", Materia::show());
    }

    public function registrarExhorto(RegistrarExhortoRequest $request, $type = 'receive')
    {
        $fromEstado = $this->estado;
        $toServicio = Evaluate::serviceByMateria($request->input('materiaClave'));

        $exhorto = new Exhorto();
        return $exhorto->registrarExhorto($type, $fromEstado, $toServicio, $request);
    }

    public function archivoExhorto(ArchivoExhortoRequest $request)
    {
        $previousExhorto = Evaluate::exhortoFromIdentify($this->estado, $request->input('exhortoOrigenId'));
        $toService = ServiceModel::find($previousExhorto->to);

        $exhorto = new Exhorto();
        return $exhorto->archivoExhorto($previousExhorto, $toService, $request);
    }

    public function consultarExhorto($folioSeguimiento)
    {
        $previousExhorto = Evaluate::exhortoByFolioSeguimiento($this->estado, $folioSeguimiento);
        $toService = ServiceModel::find($previousExhorto->to);

        $exhorto = new Exhorto();
        return $exhorto->consultarExhorto($toService, $folioSeguimiento);
    }

    public function actualizarExhorto(ActualizarExhortoRequest $request, $type = 'receive')
    {
        $previousExhorto = Evaluate::exhortoToIdentify($this->estado, $request->input('exhortoId'));
        $toService = ServiceModel::find($previousExhorto->from);

        $exhorto = new Actualizar();
        return $exhorto->actualizarExhorto($type, $previousExhorto, $toService, $request);
    }

    public function respuestaExhorto(RespuestaExhortoRequest $request, $type = 'receive')
    {
        $previousExhorto = Evaluate::exhortoToIdentify($this->estado, $request->input('exhortoId'));
        $toService = ServiceModel::find($previousExhorto->from);

        $respuesta = new Respuesta();
        return $respuesta->respuestaExhorto($type, $previousExhorto, $toService, $request);
    }

    public function archivoRespuesta(ArchivoRespuestaRequest $request)
    {
        $previousRespuesta = Evaluate::respuestaExhortoToIdentify($this->estado, $request->input('exhortoId'), $request->input('respuestaOrigenId'));
        $toService = ServiceModel::find($previousRespuesta->registro_exhorto->from);

        $respuesta = new Respuesta();
        return $respuesta->archivoRespuesta($previousRespuesta, $toService, $request);
    }

    public function promocionExhorto(PromocionExhortoRequest $request, $type = 'receive')
    {
        $previousExhorto = Evaluate::exhortoByFolioSeguimiento($this->estado, $request->input('folioSeguimiento'));
        $toService = ServiceModel::find($previousExhorto->to);

        $promocion = new Promocion();
        return $promocion->promocionExhorto($type, $previousExhorto, $toService, $request);
    }

    public function archivoPromocion(ArchivoPromocionRequest $request)
    {
        $previousPromocion = Evaluate::promocionExhorto($this->estado, $request->input('folioSeguimiento'), $request->input('folioOrigenPromocion'));
        $toService = ServiceModel::find($previousPromocion->registro_exhorto->to);

        $promocion = new Promocion();
        return $promocion->archivoPromocion($previousPromocion, $toService, $request);
    }
}

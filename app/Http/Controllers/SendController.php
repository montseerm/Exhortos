<?php

namespace App\Http\Controllers;

use App\Models\EstadoModel;
use App\Models\ServiceModel;

use App\Http\Controllers\Tools\Message;
use App\Http\Controllers\Tools\Evaluate;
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

class SendController
{
    private $servicio;
    private $estado;

    public function __construct(Request $request)
    {
        $this->servicio = ServiceModel::where('tokens.identity', $request->header('X-API-Key'))->first();
        $this->estado = EstadoModel::where('id', $request->header('Estado-Destino'))->first();
    }

    public function estados()
    {
        return Message::success("Estados", EstadoModel::select('id', 'name')->get()->toArray());
    }

    public function registrarExhorto(RegistrarExhortoRequest $request, $type = 'send')
    {
        $fromServicio = $this->servicio;
        $toEstado = $this->estado;

        $exhorto = new Exhorto();
        return $exhorto->registrarExhorto($type, $fromServicio, $toEstado, $request);
    }

    public function archivoExhorto(ArchivoExhortoRequest $request)
    {
        $previousExhorto = Evaluate::exhortoFromIdentify($this->servicio, $request->input('exhortoOrigenId'));
        $toEstado = EstadoModel::find($previousExhorto->to);

        $archivo = new Exhorto();
        return $archivo->archivoExhorto($previousExhorto, $toEstado, $request);
    }

    public function consultarExhorto($folioSeguimiento)
    {
        $previousExhorto = Evaluate::exhortoByFolioSeguimiento($this->servicio, $folioSeguimiento);
        $toEstado = EstadoModel::find($previousExhorto->to);

        $consultar = new Exhorto();
        return $consultar->consultarExhorto($toEstado, $folioSeguimiento);
    }

    public function actualizarExhorto(ActualizarExhortoRequest $request, $type = 'send')
    {
        $previousExhorto = Evaluate::exhortoToIdentify($this->servicio, $request->input('exhortoId'));
        $toEstado = EstadoModel::find($previousExhorto->from);

        $actualizar = new Actualizar();
        return $actualizar->actualizarExhorto($type, $previousExhorto, $toEstado, $request);
    }

    public function respuestaExhorto(RespuestaExhortoRequest $request, $type = 'send')
    {
        $previousExhorto = Evaluate::exhortoToIdentify($this->servicio, $request->input('exhortoId'));
        $toEstado = EstadoModel::find($previousExhorto->from);

        $respuesta = new Respuesta();
        return $respuesta->respuestaExhorto($type, $previousExhorto, $toEstado, $request);
    }

    public function archivoRespuesta(ArchivoRespuestaRequest $request)
    {
        $previousRespuesta = Evaluate::respuestaExhortoToIdentify($this->servicio, $request->input('exhortoId'), $request->input('respuestaOrigenId'));
        $toEstado = EstadoModel::find($previousRespuesta->registro_exhorto->from);

        $archivo = new Respuesta();
        return $archivo->archivoRespuesta($previousRespuesta, $toEstado, $request);
    }

    public function promocionExhorto(PromocionExhortoRequest $request, $type = 'send')
    {
        $previousExhorto = Evaluate::exhortoByFolioSeguimiento($this->servicio, $request->input('folioSeguimiento'));
        $toEstado = EstadoModel::find($previousExhorto->to);

        $promocion = new Promocion();
        return $promocion->promocionExhorto($type, $previousExhorto, $toEstado, $request);
    }

    public function archivoPromocion(ArchivoPromocionRequest $request)
    {
        $previousPromocion = Evaluate::promocionExhorto($this->servicio, $request->input('folioSeguimiento'), $request->input('folioOrigenPromocion'));
        $toEstado = EstadoModel::find($previousPromocion->registro_exhorto->to);

        $archivo = new Promocion();
        return $archivo->archivoPromocion($previousPromocion, $toEstado, $request);
    }
}

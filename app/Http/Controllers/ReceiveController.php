<?php

namespace App\Http\Controllers;

use App\Models\EstadoModel;
use App\Models\ServiceModel;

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

class ReceiveController
{
    private $estado;

    public function __construct(Request $request)
    {
        $this->estado = EstadoModel::where('tokens.identity', $request->header('X-API-Key'))->first();
    }

    /**
     * Registra el exhorto recibido por un estado.
     *
     * @param RegistrarExhortoRequest $request Los datos de la solicitud de registro de exhorto.
     * @param string $type El tipo de exhorto a registrar ('receive' o 'send').
     * 
     * @return mixed El resultado del registro del exhorto.
     */
    public function registrarExhorto(RegistrarExhortoRequest $request, $type = 'receive')
    {
        $fromEstado = $this->estado;
        $toServicio = Evaluate::serviceByMateria($request->input('materiaClave'));

        $exhorto = new Exhorto();
        return $exhorto->registrarExhorto($type, $fromEstado, $toServicio, $request);
    }

    /**
     * Registra el archivo del exhorto previamente registrado por un estado.
     *
     * @param ArchivoExhortoRequest $request Los datos de la solicitud de archivo de exhorto.
     * 
     * @return mixed El resultado del archivo del exhorto.
     */
    public function archivoExhorto(ArchivoExhortoRequest $request)
    {
        $fromEstado = $this->estado;
        $previousExhorto = Evaluate::exhortoFromIdentify($fromEstado, $request->input('exhortoOrigenId'));
        $toService = ServiceModel::find($previousExhorto->to);

        $exhorto = new Exhorto();
        $response = $exhorto->archivoExhorto($fromEstado, $toService, $previousExhorto, $request);
        $exhorto->updateExhorto($previousExhorto);

        return $response;
    }

    /**
     * Consulta el exhorto previamente registrado por un estado.
     *
     * @param string $folioSeguimiento El folio de seguimiento del exhorto a consultar.
     * 
     * @return mixed El resultado de la consulta del exhorto.
     */
    public function consultarExhorto($folioSeguimiento)
    {
        $fromEstado = $this->estado;
        $previousExhorto = Evaluate::exhortoByFolioSeguimiento($fromEstado, $folioSeguimiento);
        $toService = ServiceModel::find($previousExhorto->to);

        $exhorto = new Exhorto();
        return $exhorto->consultarExhorto($fromEstado, $toService, $folioSeguimiento);
    }

    /**
     * Recibe la actualización de un exhorto previamente enviado por un servicio del PJCDMX.
     *
     * @param ActualizarExhortoRequest $request Los datos de la solicitud de actualización de exhorto.
     * @param string $type El tipo de exhorto a actualizar ('receive' o 'send').
     * 
     * @return mixed El resultado de la actualización del exhorto.
     */
    public function actualizarExhorto(ActualizarExhortoRequest $request, $type = 'receive')
    {
        $fromEstado = $this->estado;
        $previousExhorto = Evaluate::exhortoToIdentify($fromEstado, $request->input('exhortoId'));
        $toService = ServiceModel::find($previousExhorto->from);

        $exhorto = new Actualizar();
        return $exhorto->actualizarExhorto($type, $fromEstado, $toService, $previousExhorto, $request);
    }

    /**
     * Registra la respuesta del estado, de un exhorto previamente enviado por un servicio del PJCDMX.
     *
     * @param RespuestaExhortoRequest $request Los datos de la solicitud de respuesta de exhorto.
     * @param string $type El tipo de exhorto a responder ('receive' o 'send').
     * 
     * @return mixed El resultado del registro de la respuesta del exhorto.
     */
    public function respuestaExhorto(RespuestaExhortoRequest $request, $type = 'receive')
    {
        $fromEstado = $this->estado;
        $previousExhorto = Evaluate::exhortoToIdentify($fromEstado, $request->input('exhortoId'));
        $toService = ServiceModel::find($previousExhorto->from);

        $respuesta = new Respuesta();
        return $respuesta->respuestaExhorto($type, $fromEstado, $toService, $previousExhorto, $request);
    }

    /**
     * Registra el archivo de la respuesta del estado, de un exhorto previamente enviado por un servicio del PJCDMX.
     *
     * @param ArchivoRespuestaRequest $request Los datos de la solicitud de archivo de respuesta.
     * 
     * @return mixed El resultado del archivo de la respuesta del exhorto.
     */
    public function archivoRespuesta(ArchivoRespuestaRequest $request)
    {
        $fromEstado = $this->estado;
        $previousRespuesta = Evaluate::respuestaExhortoToIdentify($fromEstado, $request->input('exhortoId'), $request->input('respuestaOrigenId'));
        $toService = ServiceModel::find($previousRespuesta->registro_exhorto->from);

        $respuesta = new Respuesta();
        $response = $respuesta->archivoRespuesta($fromEstado, $toService, $previousRespuesta, $request);
        $respuesta->updateRespuesta($previousRespuesta);

        return $response;
    }

    /**
     * Registra una promoción de un exhorto previamente enviado por un estado.
     *
     * @param PromocionExhortoRequest $request Los datos de la solicitud de promoción de exhorto.
     * @param string $type El tipo de exhorto a promocionar ('receive' o 'send').
     * 
     * @return mixed El resultado del registro de la promoción del exhorto.
     */
    public function promocionExhorto(PromocionExhortoRequest $request, $type = 'receive')
    {
        $fromEstado = $this->estado;
        $previousExhorto = Evaluate::exhortoByFolioSeguimiento($fromEstado, $request->input('folioSeguimiento'));
        $toService = ServiceModel::find($previousExhorto->to);

        $promocion = new Promocion();
        return $promocion->promocionExhorto($type, $fromEstado, $toService, $previousExhorto, $request);
    }

    /**
     * Registra el archivo de la promoción de un exhorto previamente enviado por un estado.
     *
     * @param ArchivoPromocionRequest $request Los datos de la solicitud de archivo de promoción.
     * 
     * @return mixed El resultado del archivo de la promoción del exhorto.
     */
    public function archivoPromocion(ArchivoPromocionRequest $request)
    {
        $fromEstado = $this->estado;
        $previousPromocion = Evaluate::promocionExhorto($fromEstado, $request->input('folioSeguimiento'), $request->input('folioOrigenPromocion'));
        $toService = ServiceModel::find($previousPromocion->registro_exhorto->to);

        $promocion = new Promocion();
        return $promocion->archivoPromocion($fromEstado, $toService, $previousPromocion, $request);
    }
}

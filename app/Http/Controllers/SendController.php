<?php

namespace App\Http\Controllers;

use App\Interfaces\IMessage;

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

use Illuminate\Http\Exceptions\HttpResponseException;

class SendController
{
    private $servicio;
    private $estado;
    private $iMessage;

    public function __construct(Request $request, IMessage $iMessage)
    {
        $this->iMessage = $iMessage;
        $this->servicio = ServiceModel::where('tokens.identity', $request->header('X-API-Key'))->first();
        $this->estado = EstadoModel::where('id', $request->header('Estado-Destino'))->first();
    }

    /**
     * Registra el exhorto enviado por un servicio.
     *
     * @param RegistrarExhortoRequest $request Los datos de la solicitud de registro de exhorto.
     * @param string $type El tipo de exhorto a registrar ('send' o 'receive').
     * 
     * @return mixed El resultado del registro del exhorto.
     */
    public function registrarExhorto(RegistrarExhortoRequest $request, $type = 'send')
    {
        $fromServicio = $this->servicio;
        $toEstado = $this->estado;

        if ($toEstado == null) {
            throw new HttpResponseException(
                $this->iMessage->error('El estado destino no existe.', 404)
            );
        }

        $exhorto = new Exhorto();
        return $exhorto->registrarExhorto($type, $fromServicio, $toEstado, $request);
    }

    /**
     * Registra el archivo del exhorto previamente enviado por un servicio.
     *
     * @param ArchivoExhortoRequest $request Los datos de la solicitud de archivo de exhorto.
     * 
     * @return mixed El resultado del archivo del exhorto.
     */
    public function archivoExhorto(ArchivoExhortoRequest $request)
    {
        $fromServicio = $this->servicio;
        $previousExhorto = Evaluate::exhortoFromIdentify($fromServicio, $request->input('exhortoOrigenId'));
        $toEstado = EstadoModel::find($previousExhorto->to);

        $archivo = new Exhorto();
        $response = $archivo->archivoExhorto($fromServicio, $toEstado, $previousExhorto, $request);
        $archivo->updateExhorto($previousExhorto);

        return $response;
    }

    /**
     * Consulta el exhorto enviado a un estado.
     *
     * @param string $folioSeguimiento El folio de seguimiento del exhorto a consultar.
     * 
     * @return mixed El resultado de la consulta del exhorto.
     */
    public function consultarExhorto($folioSeguimiento)
    {
        $fromServicio = $this->servicio;
        $previousExhorto = Evaluate::exhortoByFolioSeguimiento($fromServicio, $folioSeguimiento);
        $toEstado = EstadoModel::find($previousExhorto->to);

        $consultar = new Exhorto();
        return $consultar->consultarExhorto($fromServicio, $toEstado, $folioSeguimiento);
    }

    /**
     * Envía la actualización de un exhorto previamente recibido por un estado.
     *
     * @param ActualizarExhortoRequest $request Los datos de la solicitud de actualización de exhorto.
     * @param string $type El tipo de exhorto a actualizar ('send' o 'receive').
     * 
     * @return mixed El resultado de la actualización del exhorto.
     */
    public function actualizarExhorto(ActualizarExhortoRequest $request, $type = 'send')
    {
        $fromServicio = $this->servicio;
        $previousExhorto = Evaluate::exhortoToIdentify($fromServicio, $request->input('exhortoId'));
        $toEstado = EstadoModel::find($previousExhorto->from);

        $actualizar = new Actualizar();
        return $actualizar->actualizarExhorto($type, $fromServicio, $toEstado, $previousExhorto, $request);
    }

    /**
     * Envía la respuesta de un exhorto previamente recibido por un estado.
     *
     * @param RespuestaExhortoRequest $request Los datos de la solicitud de respuesta de exhorto.
     * @param string $type El tipo de exhorto a responder ('send' o 'receive').
     * 
     * @return mixed El resultado de la respuesta del exhorto.
     */
    public function respuestaExhorto(RespuestaExhortoRequest $request, $type = 'send')
    {
        $fromServicio = $this->servicio;
        $previousExhorto = Evaluate::exhortoToIdentify($fromServicio, $request->input('exhortoId'));
        $toEstado = EstadoModel::find($previousExhorto->from);

        $respuesta = new Respuesta();
        return $respuesta->respuestaExhorto($type, $fromServicio, $toEstado, $previousExhorto, $request);
    }

    /**
     * Registra el archivo de la respuesta de un exhorto, donde la respuesta fue 
     * previamente enviada por un servicio.
     *
     * @param ArchivoRespuestaRequest $request Los datos de la solicitud de archivo de respuesta.
     * 
     * @return mixed El resultado del archivo de la respuesta del exhorto.
     */
    public function archivoRespuesta(ArchivoRespuestaRequest $request)
    {
        $fromServicio = $this->servicio;
        $previousRespuesta = Evaluate::respuestaExhortoToIdentify($fromServicio, $request->input('exhortoId'), $request->input('respuestaOrigenId'));
        $toEstado = EstadoModel::find($previousRespuesta->registro_exhorto->from);

        $archivo = new Respuesta();
        $response = $archivo->archivoRespuesta($fromServicio, $toEstado, $previousRespuesta, $request);
        $archivo->updateRespuesta($previousRespuesta);

        return $response;
    }

    /**
     * Envía una promoción de un exhorto previamente enviado por un servicio del PJCDMX.
     *
     * @param PromocionExhortoRequest $request Los datos de la solicitud de promoción de exhorto.
     * @param string $type El tipo de exhorto a promocionar ('send' o 'receive').
     * 
     * @return mixed El resultado de la promoción del exhorto.
     */
    public function promocionExhorto(PromocionExhortoRequest $request, $type = 'send')
    {
        $fromServicio = $this->servicio;
        $previousExhorto = Evaluate::exhortoByFolioSeguimiento($fromServicio, $request->input('folioSeguimiento'));
        $toEstado = EstadoModel::find($previousExhorto->to);

        $promocion = new Promocion();
        return $promocion->promocionExhorto($type, $fromServicio, $toEstado, $previousExhorto, $request);
    }

    /**
     * Registra el archivo de la promoción de un exhorto previamente enviado por un servicio del PJCDMX.
     *
     * @param ArchivoPromocionRequest $request Los datos de la solicitud de archivo de promoción.
     * 
     * @return mixed El resultado del archivo de la promoción del exhorto.
     */
    public function archivoPromocion(ArchivoPromocionRequest $request)
    {
        $fromServicio = $this->servicio;
        $previousPromocion = Evaluate::promocionExhorto($fromServicio, $request->input('folioSeguimiento'), $request->input('folioOrigenPromocion'));
        $toEstado = EstadoModel::find($previousPromocion->registro_exhorto->to);

        $archivo = new Promocion();
        return $archivo->archivoPromocion($fromServicio, $toEstado, $previousPromocion, $request);
    }
}

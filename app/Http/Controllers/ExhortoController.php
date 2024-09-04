<?php

namespace App\Http\Controllers;

use App\Interfaces\IMessage;
use App\Interfaces\IExhorto;
use App\Http\Requests\RecibirExhortoRequest;
use App\Http\Requests\ActualizarExhortoRequest;
use App\Http\Requests\RespuestaExhortoRequest;

class ExhortoController extends Controller
{
    protected $IExhorto;
    protected $IMessage;

    public function __construct(IExhorto $IExhorto, IMessage $IMessage)
    {
        $this->IExhorto = $IExhorto;
        $this->IMessage = $IMessage;
    }

    public function show($id = null)
    {
        $exhorto = $this->IExhorto->show($id);

        if (!$exhorto['success']) {
            $this->IMessage->messageFalse($exhorto['message'], $exhorto['code']);
        } else {
            $this->IMessage->messageTrue($exhorto['message'], $exhorto['data']);
        }

        return $this->IMessage->response();
    }

    public function update(ActualizarExhortoRequest $request)
    {
        $exhorto = $this->IExhorto->update($request);

        if (!$exhorto['success']) {
            $this->IMessage->messageFalse($exhorto['message'], $exhorto['code'], $exhorto['error']);
        } else {
            $this->IMessage->messageTrue($exhorto['message'], $exhorto['data']);
        }

        return $this->IMessage->response();
    }

    public function save(RecibirExhortoRequest $request)
    {
        $this->IExhorto->save($request);

        $this->IMessage->messageTrue('Exhorto recibido.', [
            'exhortoOrigenId' => $request->exhortoOrigenId,
            'fechaHora' => now()->setTimezone('America/Mexico_City')->format('Y-m-d H:i:s')
        ]);

        return $this->IMessage->response();
    }

    public function saveRespuesta(RespuestaExhortoRequest $request)
    {
        $this->IExhorto->saveRespuesta($request);

        $this->IMessage->messageTrue('Respuesta enviada.', [
            'exhortoId' => $request->exhortoId,
            'fechaHora' => now()->setTimezone('America/Mexico_City')->format('Y-m-d H:i:s')
        ]);

        return $this->IMessage->response();
    }
}

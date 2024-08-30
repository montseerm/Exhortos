<?php

namespace App\Http\Controllers;

use App\Interfaces\IMessage;
use App\Interfaces\IExhorto;
use App\Http\Requests\RecibirExhortoRequest;
use App\Http\Requests\ActualizarExhortoRequest;
use App\Models\User;
use App\Models\ExhortoNacionalModel;
use Illuminate\Http\Request;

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
            return $this->IMessage->messageFalse($exhorto['message'], $exhorto['code']);
        }

        return $this->IMessage->messageTrue('Exhorto encontrado.', $exhorto['data']);
    }

    public function update(ActualizarExhortoRequest $request)
    {
        $exhorto = $this->IExhorto->update($request);

        if (!$exhorto['success']) {
            return $this->IMessage->messageFalse($exhorto['message'], 404);
        }
        return $this->IMessage->messageTrue('Exhorto actualizado.', $exhorto['data']);
    }

    public function save(RecibirExhortoRequest $request)
    {
        $this->IExhorto->save($request);

        return $this->IMessage->messageTrue('Exhorto recibido.', [
            'exhortoOrigenId' => $request->exhortoOrigenId,
            'fechaHora' => now()->setTimezone('America/Mexico_City')->format('Y-m-d H:i:s')
        ]);
    }
}

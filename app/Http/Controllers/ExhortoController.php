<?php

namespace App\Http\Controllers;

use App\Interfaces\IMessage;
use App\Interfaces\IExhorto;
use App\Http\Requests\RecibirExhortoRequest;
use App\Http\Requests\ActualizarExhortoRequest;

class ExhortoController extends Controller
{
    protected $IExhorto;
    private $IMessage;

    public function __construct(IExhorto $IExhorto, IMessage $IMessage)
    {
        $this->IExhorto = $IExhorto;
        $this->IMessage = $IMessage;
    }

    private function message($success, $message, $code, $errors = [], $data = [])
    {
        $this->IMessage->setSuccess($success);
        $this->IMessage->setMessage($message);
        $this->IMessage->setCode($code);
        $this->IMessage->setData($data);
        $this->IMessage->setErrors($errors);

        return $this->IMessage->response();
    }

    public function show($id = null)
    {
        $exhorto = $this->IExhorto->show($id);

        if (!$exhorto['success']) {
            return $this->message(false, "{$exhorto['message']}", 404);
        }

        return $this->message(true, 'Exhorto encontrado.', 200, [], $exhorto['data']);
    }

    public function update(ActualizarExhortoRequest $request)
    {
        $exhorto = $this->IExhorto->update($request);

        if (!$exhorto['success']) {
            return $this->message(false, "{$exhorto['message']}", 404);
        }

        return $this->message(true, 'Exhorto actualizado.', 200, [], $exhorto['data']);
    }

    public function save(RecibirExhortoRequest $request)
    {
        $idGenerado = $this->IExhorto->save($request);

        return $this->message(true, 'Exhorto recibido.', 200, [
            'exhortoOrigenId' => $request->exhortoOrigenId,
            'fechaHora' => now()->setTimezone('America/Mexico_City')->format('Y-m-d H:i:s')
        ]);
    }
}

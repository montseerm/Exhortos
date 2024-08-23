<?php

namespace App\Http\Controllers;

use App\Interfaces\IMessage;
use App\Interfaces\IExhorto;
use App\Http\Requests\RecibirExhortoRequest;

class ExhortoController extends Controller
{
    protected $IExhorto;
    private $IMessage;

    public function __construct(IExhorto $IExhorto, IMessage $IMessage)
    {
        $this->IExhorto = $IExhorto;
        $this->IMessage = $IMessage;
    }

    private function message($success, $message, $code, $data = [])
    {
        $this->IMessage->setSuccess($success);
        $this->IMessage->setMessage($message);
        $this->IMessage->setCode($code);
        $this->IMessage->setData($data);

        return $this->IMessage->response();
    }

    public function save(RecibirExhortoRequest $request)
    {
        $idGenerado = $this->IExhorto->save($request);

        return $this->message(true, 'Exhorto recibido.', 200, [
            'exhortoOrigenId' => $idGenerado,
            'fechaHora' => now()->format('Y-m-d H:i:s')
        ]);
    }
}

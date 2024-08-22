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

    public function save(RecibirExhortoRequest $request)
    {
        $idGenerado = $this->IExhorto->save($request);

        $this->IMessage->setSuccess(true);
        $this->IMessage->setMessage('Exhorto recibido.');
        $this->IMessage->setCode(200);
        $this->IMessage->setData([
            'exhortoOrigenId' => $idGenerado,
            'fechaHora' => now()->format('Y-m-d H:i:s')
        ]);

        return $this->IMessage->response();
    }
}

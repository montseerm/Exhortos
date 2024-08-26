<?php

namespace App\Http\Controllers;

use App\Interfaces\IMessage;
use App\Interfaces\IArchivo;
use App\Http\Requests\RecibirArchivoRequest;
use App\Interfaces\IExhorto;

class ArchivoController extends Controller
{
    protected $IArchivo;
    private $IMessage;
    private $IExhorto;

    public function __construct(IArchivo $IArchivo, IMessage $IMessage, IExhorto $IExhorto)
    {
        $this->IArchivo = $IArchivo;
        $this->IMessage = $IMessage;
        $this->IExhorto = $IExhorto;
    }

    private function message($success, $message, $code, $errors = [], $data = [])
    {
        $this->IMessage->setSuccess($success);
        $this->IMessage->setMessage($message);
        $this->IMessage->setCode($code);
        $this->IMessage->setErrors($errors);
        $this->IMessage->setData($data);

        return $this->IMessage->response();
    }

    public function save(RecibirArchivoRequest $request)
    {
        // Recibe el archivo y el id del exhorto nacional
        $file = $request->file('archivo');
        $idExhortoNacional = $request->input('exhortoOrigenId');

        // Guarda el archivo y obtiene el resultado
        $result = $this->IArchivo->save($file, $idExhortoNacional);

        // Retornar respuesta
        if (!$result['success']) {
            return $this->message(false, "No se puedo agregar el archivo al exhorto", 500, [$result['message']]);
        } else {
            return $this->message(true, "Archivo agregado al exhorto", 200, [], [
                'archivo' => [
                    'nombreArchivo' => $this->IArchivo->getFileName(),
                    'tamaño' => $this->IArchivo->getFileSize()
                ],
                'acuse' => $this->IExhorto->showAcuse($idExhortoNacional)
            ]);
        }
    }
}

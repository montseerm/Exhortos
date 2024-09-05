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

    public function saveArchivoExhorto(RecibirArchivoRequest $request)
    {
        // Recibe el archivo y el id del exhorto nacional
        $file = $request->file('archivo');
        $idExhortoOrigen = $request->input('exhortoOrigenId');

        // Guarda el archivo y obtiene el resultado
        $result = $this->IArchivo->save($file, $idExhortoOrigen, 'exhorto');

        // Retornar respuesta
        if (!$result['success']) {
            $this->IMessage->messageFalse('No se puedo agregar el archivo al exhorto', $result['code'], [$result['message']]);
        } else {
            $this->IMessage->messageTrue('Archivo agregado al exhorto.', [
                'archivo' => [
                    'nombreArchivo' => $this->IArchivo->getFileName(),
                    'tamaño' => $this->IArchivo->getFileSize()
                ],
                'acuse' => $this->IExhorto->showAcuse($idExhortoOrigen, 'exhorto')
            ]);
        }

        return $this->IMessage->response();
    }

    public function saveArchivoRespuesta(RecibirArchivoRequest $request)
    {
        // Recibe el archivo y el id del exhorto nacional
        $file = $request->file('archivo');
        $idExhortoOrigen = $request->input('exhortoOrigenId');

        // Guarda el archivo y obtiene el resultado
        $result = $this->IArchivo->save($file, $idExhortoOrigen, 'respuesta');

        // Retornar respuesta
        if (!$result['success']) {
            $this->IMessage->messageFalse('No se puedo agregar el archivo a la respuesta', $result['code'], [$result['message']]);
        } else {
            $this->IMessage->messageTrue('Archivo agregado a la respuesta', [
                'archivo' => [
                    'nombreArchivo' => $this->IArchivo->getFileName(),
                    'tamaño' => $this->IArchivo->getFileSize()
                ],
                'acuse' => $this->IExhorto->showAcuse($idExhortoOrigen, 'respuesta')
            ]);
        }

        return $this->IMessage->response();
    }
}

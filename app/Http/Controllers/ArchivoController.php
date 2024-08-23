<?php

namespace App\Http\Controllers;

use App\Interfaces\IMessage;
use App\Interfaces\IArchivo;
use App\Http\Requests\RecibirArchivoRequest;

class ArchivoController extends Controller
{
    protected $IArchivo;
    private $IMessage;

    public function __construct(IArchivo $IArchivo, IMessage $IMessage)
    {
        $this->IArchivo = $IArchivo;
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

    public function save(RecibirArchivoRequest $request)
    {
        //Recibe el archivo y el id del exhorto nacional
        $file = $request->file('archivo');
        $idExhortoNacional = $request->input('exhortoOrigenId');

        //Guarda el archivo
        $successSave = $this->IArchivo->save($file, $idExhortoNacional);

        if (!$successSave) {
            return $this->message(false, 'No se pudo guardar el archivo', 500);
        }

        return $this->message(true, 'Archivo guardado', 200, [
            'archivo' => [
                'nombreArchivo' => $this->IArchivo->getFileName(),
                'tamaño' => $this->IArchivo->getFileSize()
            ],
            'acuse' => ''
        ]);
    }
}

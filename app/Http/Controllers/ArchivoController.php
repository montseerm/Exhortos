<?php

namespace App\Http\Controllers;

use App\Interfaces\IMessage;
use App\Interfaces\IArchivo;
use App\Interfaces\IExhorto;

use App\Http\Requests\RecibirArchivoRequest;
use App\Http\Requests\RecibirArchivoPromocionRequest;

use App\Http\Controllers\Archivo\Save\SaveDatabaseOracle;
use App\Http\Controllers\Archivo\Save\SaveDatabaseMysql;
use App\Http\Controllers\Exhorto\Acuse\AcuseMysql;
use App\Http\Controllers\Exhorto\Acuse\AcuseOracle;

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
        // Guarda el archivo.
        $this->IArchivo->save($request->file('archivo'), new SaveDatabaseOracle($request));

        // Retornar respuesta.
        $this->IMessage->messageTrue('Archivo agregado al exhorto.', [
            'archivo' => [
                'nombreArchivo' => $this->IArchivo->getFileName(),
                'tamaño' => $this->IArchivo->getFileSize()
            ],
            'acuse' => $this->IExhorto->showAcuse(new AcuseOracle($request))
        ]);

        return $this->IMessage->response();
    }

    public function saveArchivoPromocion(RecibirArchivoPromocionRequest $request)
    {
        // Guarda el archivo
        $this->IArchivo->save($request->file('archivo'), new SaveDatabaseOracle($request));

        // Retornar respuesta
        $this->IMessage->messageTrue('Archivo agregado a la promoción.', [
            'archivo' => [
                'nombreArchivo' => $this->IArchivo->getFileName(),
                'tamaño' => $this->IArchivo->getFileSize()
            ],
            'acuse' => $this->IExhorto->showAcuse(new AcuseOracle($request))
        ]);

        return $this->IMessage->response();
    }

    public function saveArchivoRespuesta(RecibirArchivoRequest $request)
    {
        // Guarda el archivo
        $this->IArchivo->save($request->file('archivo'), new SaveDatabaseMysql($request));

        // Retornar respuesta
        $this->IMessage->messageTrue('Archivo agregado a la respuesta', [
            'archivo' => [
                'nombreArchivo' => $this->IArchivo->getFileName(),
                'tamaño' => $this->IArchivo->getFileSize()
            ],
            'acuse' => $this->IExhorto->showAcuse(new AcuseMysql($request))
        ]);

        return $this->IMessage->response();
    }
}

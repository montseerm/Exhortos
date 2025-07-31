<?php

namespace App\Http\Controllers\Respuesta;

use App\Models\RespuestaExhortoModel;
use App\Models\RespuestaArchivoModel;

use App\Http\Controllers\Tools\Client;
use App\Http\Controllers\Tools\Archivo;

class Respuesta
{
    public function respuestaExhorto($type, $from, $to, $previousExhorto, $request)
    {
        $client = new Client($from, $to, 'respuesta_exhorto');

        $response = $client->post($request);

        $this->saveRespuesta($type, $previousExhorto, $request, $response);

        return $response;
    }

    public function archivoRespuesta($from, $to, $previousRespuesta, $request)
    {
        $archivo = new Archivo($request->file('archivo'));
        $client = new Client($from, $to, 'archivo_respuesta');

        $response = $client->post($request, $archivo);

        $requestToSave = array_merge($request->all(), ['file_details' => $archivo->info()]);

        $this->saveArchivo($previousRespuesta, $requestToSave, $response);

        return $response;
    }

    public function saveRespuesta($type, $previousExhorto, $request, $response)
    {
        $respuesta = new RespuestaExhortoModel();
        $respuesta->type = $type;
        $respuesta->request = $request->all();
        $respuesta->response = $response;
        $previousExhorto->respuestas()->save($respuesta);
    }

    public function saveArchivo($previousRespuesta, $request, $response)
    {
        $archivo = new RespuestaArchivoModel();
        $archivo->request = $request;
        $archivo->response = $response;
        $previousRespuesta->archivos()->save($archivo);
    }
}

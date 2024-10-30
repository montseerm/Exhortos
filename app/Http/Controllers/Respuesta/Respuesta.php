<?php

namespace App\Http\Controllers\Respuesta;

use App\Models\RespuestaExhortoModel;
use App\Models\RespuestaArchivoModel;

use App\Http\Controllers\Tools\Client;
use App\Http\Controllers\Tools\Archivo;

class Respuesta
{
    public function respuestaExhorto($type, $previousExhorto, $to, $request)
    {
        $client = new Client($to->url['respuesta_exhorto']);
        $response = $client->post($to->tokens['api'], $request);

        $this->saveRespuesta($type, $previousExhorto, $request, $response);

        return $response;
    }

    public function archivoRespuesta($previousRespuesta, $to, $request)
    {
        $archivo = new Archivo($request->file('archivo'));
        $data = [
            'exhortoId' => $request->input('exhortoId'),
            'respuestaOrigenId' => $request->input('respuestaOrigenId'),
        ];

        $client = new Client($to->url['archivo_respuesta']);
        $response = $client->post($to->tokens['api'], $data, $archivo);

        $this->saveArchivo($previousRespuesta, $archivo->info(), $response);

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

    public function saveArchivo($previousRespuesta, $fileInfo, $response)
    {
        $archivo = new RespuestaArchivoModel();
        $archivo->request = $fileInfo;
        $archivo->response = $response;
        $previousRespuesta->archivos()->save($archivo);
    }
}

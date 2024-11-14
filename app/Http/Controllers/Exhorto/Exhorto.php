<?php

namespace App\Http\Controllers\Exhorto;

use App\Models\RegistrarExhortoModel;
use App\Models\RegistrarArchivoModel;

use App\Http\Controllers\Tools\Mongo;
use App\Http\Controllers\Tools\Client;
use App\Http\Controllers\Tools\Archivo;


class Exhorto
{
    public function registrarExhorto($type, $from, $to, $request)
    {
        $client = new Client($to->url['registrar_exhorto'], $to->tokens['api']);
        $response = $client->post($request);

        $this->saveExhorto($type, $from, $to, $request, $response);

        return $response;
    }

    public function archivoExhorto($previousExhorto, $to, $request)
    {
        $archivo = new Archivo($request->file('archivo'));
        $data = [
            'exhortoOrigenId' => $request->input('exhortoOrigenId'),
        ];

        $client = new Client($to->url['archivo_exhorto'], $to->tokens['api']);
        $response = $client->post($data, $archivo);

        $this->saveArchivo($previousExhorto, $archivo->info(), $response);

        return $response;
    }

    public function consultarExhorto($to, $folioSeguimiento)
    {
        $client = new Client($to->url['consultar_exhorto'], $to->tokens['api']);
        $response = $client->get($folioSeguimiento);

        return $response;
    }

    public function saveExhorto($type, $from, $to, $request, $response)
    {
        $registrar = new RegistrarExhortoModel();
        $registrar->type = $type;
        $registrar->from = Mongo::objectId($from->id);
        $registrar->to = Mongo::objectId($to->id);
        $registrar->request = $request->all();
        $registrar->response = $response;
        $registrar->save();
    }

    public function saveArchivo($previousExhorto, $fileInfo, $response)
    {
        $registrar = new RegistrarArchivoModel();
        $registrar->request = $fileInfo;
        $registrar->response = $response;
        $previousExhorto->archivos()->save($registrar);
    }
}

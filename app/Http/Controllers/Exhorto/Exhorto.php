<?php

namespace App\Http\Controllers\Exhorto;

use MongoDB\BSON\ObjectId;
use App\Models\RegistrarModel;
use App\Http\Controllers\Tools\Mongo;
use App\Http\Controllers\Tools\Client;
use App\Http\Controllers\Tools\Archivo;

class Exhorto
{
    public function registrarExhorto($type, $from, $to, $request)
    {
        $client = new Client($to->url['registrar']);
        $response = $client->post($request);

        $this->saveExhorto($type, $from, $to, $request, $response);

        return $response;
    }

    public function archivoExhorto($type, $from, $to, $request)
    {
        $client = new Client($to->url['archivo_exhorto']);
        $response = $client->post($request->all());

        $archivo = new Archivo($request->file('archivo'));
        $request->archivo = $archivo->info();

        $this->saveArchivo($type, $from, $to, $request, $response);

        return $response;
    }

    public function saveExhorto($type, $from, $to, $request, $response)
    {
        $registrar = new RegistrarModel();
        $registrar->type = $type;
        $registrar->from = Mongo::objectId($from->id);
        $registrar->to = Mongo::objectId($to->id);
        $registrar->request = $request->all();
        $registrar->response = $response;
        $registrar->save();
    }

    public function saveArchivo($type, $from, $to, $request, $response)
    {
        $registrar = new RegistrarModel();
        $registrar->type = $type;
        $registrar->from = Mongo::objectId($from->id);
        $registrar->to = Mongo::objectId($to->id);
        $registrar->request = $request->all();
        $registrar->response = $response;
        $registrar->save();
    }
}

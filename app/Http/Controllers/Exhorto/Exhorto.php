<?php

namespace App\Http\Controllers\Exhorto;

use App\Models\RegistrarExhortoModel;
use App\Models\RegistrarArchivoModel;

use App\Http\Controllers\Tools\Client;
use App\Http\Controllers\Tools\Archivo;


class Exhorto
{
    public function registrarExhorto($type, $from, $to, $request)
    {
        $client = new Client($from, $to, 'registrar_exhorto');
        $response = $client->post($request);

        $this->saveExhorto($type, $from, $to, $request, $response);

        return $response;
    }

    public function archivoExhorto($from, $to, $previousExhorto, $request)
    {
        $archivo = new Archivo($request->file('archivo'));
        $client = new Client($from, $to, 'archivo_exhorto');

        $response = $client->post($request, $archivo);

        $requestToSave = array_merge($request->all(), $archivo->info());

        $this->saveArchivo($previousExhorto, $requestToSave, $response);

        return $response;
    }

    public function consultarExhorto($from, $to, $folioSeguimiento)
    {
        $client = new Client($from, $to, 'consultar_exhorto');

        $response = $client->get($folioSeguimiento);

        return $response;
    }

    public function updateExhorto($previousExhorto)
    {
        $totalArchivosRequest = $previousExhorto->filesRequest;
        $totalArchivosRecibidos = $previousExhorto->archivos->count();

        $previousExhorto->filesReceived = $totalArchivosRecibidos;
        $previousExhorto->complete = ($totalArchivosRequest === $totalArchivosRecibidos);
        $previousExhorto->save();

        return $previousExhorto;
    }

    public function saveExhorto($type, $from, $to, $request, $response)
    {
        $registrar = new RegistrarExhortoModel();
        $registrar->type = $type;
        $registrar->from = $from->id;
        $registrar->to = $to->id;
        $registrar->request = $request->all();
        $registrar->response = $response;
        $registrar->filesRequest = count($request->archivos ?? []);
        $registrar->filesReceived = 0;
        $registrar->complete = false;
        $registrar->save();
    }

    public function saveArchivo($previousExhorto, $request, $response)
    {
        $registrar = new RegistrarArchivoModel();
        $registrar->request = $request;
        $registrar->response = $response;
        $previousExhorto->archivos()->save($registrar);
    }
}

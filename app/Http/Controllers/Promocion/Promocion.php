<?php

namespace App\Http\Controllers\Promocion;

use App\Models\PromocionExhortoModel;
use App\Models\PromocionArchivoModel;

use App\Http\Controllers\Tools\Client;
use App\Http\Controllers\Tools\Archivo;

class Promocion
{

    public function promocionExhorto($type, $previousExhorto, $to, $request)
    {
        $client = new Client($to->url['promocion_exhorto'], $to->tokens['api'], 'Registrar Promocion');
        $client->setTo($to);

        $response = $client->post($request);

        $this->savePromocion($type, $previousExhorto, $request, $response);

        return $response;
    }

    public function archivoPromocion($previousPromocion, $to, $request)
    {
        $archivo = new Archivo($request->file('archivo'));
        $client = new Client($to->url['archivo_promocion'], $to->tokens['api'], 'Registrar Promocion Archivo');
        $client->setTo($to);

        $response = $client->post($request, $archivo);

        $this->saveArchivo($previousPromocion, $archivo->info(), $response);

        return $response;
    }

    public function savePromocion($type, $previousExhorto, $request, $response)
    {
        $promocion = new PromocionExhortoModel();
        $promocion->type = $type;
        $promocion->request = $request->all();
        $promocion->response = $response;
        $previousExhorto->promociones()->save($promocion);
    }

    public function saveArchivo($previousPromocion, $fileInfo, $response)
    {
        $archivo = new PromocionArchivoModel();
        $archivo->request = $fileInfo;
        $archivo->response = $response;
        $previousPromocion->archivos()->save($archivo);
    }
}

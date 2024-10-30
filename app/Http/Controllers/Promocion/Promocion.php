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
        $client = new Client($to->url['promocion_exhorto']);
        $response = $client->post($to->tokens['api'], $request);

        $this->savePromocion($type, $previousExhorto, $request, $response);

        return $response;
    }

    public function archivoPromocion($previousPromocion, $to, $request)
    {
        $archivo = new Archivo($request->file('archivo'));
        $data = [
            'folioSeguimiento' => $request->input('folioSeguimiento'),
            'folioOrigenPromocion' => $request->input('folioOrigenPromocion'),
        ];

        $client = new Client($to->url['archivo_promocion']);
        $response = $client->post($to->tokens['api'], $data, $archivo);

        $this->saveArchivo($previousPromocion, $request, $response);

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

    public function saveArchivo($previousPromocion, $request, $response)
    {
        $archivo = new PromocionArchivoModel();
        $archivo->request = $request;
        $archivo->response = $response;
        $previousPromocion->archivos()->save($archivo);
    }
}

<?php

namespace App\Http\Controllers\Promocion;

use App\Models\PromocionExhortoModel;
use App\Models\PromocionArchivoModel;

use App\Http\Controllers\Tools\Client;
use App\Http\Controllers\Tools\Archivo;

class Promocion
{

    public function promocionExhorto($type, $from, $to, $previousExhorto,  $request)
    {
        $client = new Client($from, $to, 'promocion_exhorto');

        $response = $client->post($request);

        $this->savePromocion($type, $previousExhorto, $request, $response);

        return $response;
    }

    public function archivoPromocion($from, $to, $previousPromocion, $request)
    {
        $archivo = new Archivo($request->file('archivo'));
        $client = new Client($from, $to, 'archivo_promocion');

        $response = $client->post($request, $archivo);

        $requestToSave = array_merge($request->all(), ['file_details' => $archivo->info()]);

        $this->saveArchivo($previousPromocion, $requestToSave, $response);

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

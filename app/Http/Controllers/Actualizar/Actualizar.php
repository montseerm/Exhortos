<?php

namespace App\Http\Controllers\Actualizar;

use App\Http\Controllers\Tools\Client;
use App\Models\ActualizacionExhortoModel;

class Actualizar
{
    public function actualizarExhorto($type, $from, $to, $previousExhorto, $request)
    {
        $client = new Client($from, $to, 'actualizar_exhorto');

        $response = $client->post($request);

        $this->saveActualizar($type, $previousExhorto, $request, $response);

        return $response;
    }

    public function saveActualizar($type, $previousExhorto, $request, $response)
    {
        $actualizar = new ActualizacionExhortoModel();
        $actualizar->type = $type;
        $actualizar->request = $request->all();
        $actualizar->response = $response;
        $previousExhorto->actualizaciones()->save($actualizar);
    }
}

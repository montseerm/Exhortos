<?php

namespace App\Http\Controllers\Exhorto;

use App\Models\RegistrarModel;
use App\Http\Controllers\Tools\Client;

class Exhorto
{
    public function registrarExhorto($type, $from, $to, $request)
    {
        dd($from, $to, $request);
        $client = new Client($to->url->registrar);
        $response = $client->post($request);

        $this->save($type, $from, $to, $request, $response);

        return $response;
    }

    public function save($type, $from, $to, $request, $response)
    {
        $registrar = new RegistrarModel();
        $registrar->type = $type;
        $registrar->from = $from;
        $registrar->to = $to;
        $registrar->request = $request;
        $registrar->response = $response;
        $registrar->save();
    }
}

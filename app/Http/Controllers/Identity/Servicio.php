<?php

namespace App\Http\Controllers\Identity;

use App\Models\ServiceModel;
use Illuminate\Http\Request;

class Servicio
{
    public function getByToken($token)
    {
        return ServiceModel::where('token', $token)->first();
    }

    public function getById($id)
    {
        return ServiceModel::find($id);
    }

    // public function save($name, $token, $materias, $urls)
    public function save(Request $request)
    {
        $servicio = new ServiceModel();
        $servicio->name = $request->name;
        $servicio->key = $request->key;
        $servicio->token = $request->token;
        $servicio->materias = $request->materias;
        $servicio->url = $request->urls;
        $servicio->save();
    }
}
